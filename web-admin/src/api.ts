export const API_BASE = (import.meta.env.VITE_NEXAPAY_API_BASE_URL || "http://localhost:8000/api/v1/")
  .trim()
  .replace(/\/+$/, "") + "/";

export class ApiError extends Error {
  constructor(message: string, public readonly status: number) {
    super(message);
    this.name = "ApiError";
  }
}

async function request<T>(path: string, token?: string, init: RequestInit = {}): Promise<T> {
  const headers = new Headers(init.headers);
  headers.set("Accept", "application/json");
  if (init.body && !headers.has("Content-Type")) headers.set("Content-Type", "application/json");
  if (token) headers.set("Authorization", `Bearer ${token}`);
  let response: Response;
  try {
    response = await fetch(API_BASE + path.replace(/^\//, ""), { ...init, headers });
  } catch {
    throw new ApiError(`Cannot reach NEXAPAY API at ${API_BASE}. Check the API URL, network and CORS configuration.`, 0);
  }
  const text = await response.text();
  let payload: Record<string, unknown> = {};
  try { payload = text ? JSON.parse(text) as Record<string, unknown> : {}; } catch { /* non-JSON error */ }
  if (!response.ok) {
    const errors = payload.errors as Record<string, string[]> | undefined;
    const first = errors ? Object.values(errors).flat()[0] : undefined;
    throw new ApiError(first || String(payload.message || `Request failed (${response.status}).`), response.status);
  }
  return payload as T;
}

export async function login(email: string, password: string) {
  return request<{ token: string; user: Profile }>("auth/login", undefined, {
    method: "POST",
    body: JSON.stringify({ email, password, device_name: "NEXAPAY Web Admin" }),
  });
}

export async function me(token: string) {
  return request<{ user: Profile }>("auth/me", token);
}

export async function logout(token: string) {
  return request<{ message: string }>("auth/logout", token, { method: "POST", body: "{}" });
}

export function get<T>(path: string, token: string) {
  return request<T>(path, token);
}

export function post<T>(path: string, token: string, body: unknown) {
  return request<T>(path, token, { method: "POST", body: JSON.stringify(body) });
}

export function patch<T>(path: string, token: string, body: unknown) {
  return request<T>(path, token, { method: "PATCH", body: JSON.stringify(body) });
}

export function del<T>(path: string, token: string) {
  return request<T>(path, token, { method: "DELETE" });
}

export interface Profile {
  id?: string;
  name: string;
  email: string;
  role: string;
  organization: { id?: string; display_name: string; default_currency: string };
}

export interface ApiPage<T> {
  data: T[];
  total?: number;
  current_page?: number;
  last_page?: number;
}
