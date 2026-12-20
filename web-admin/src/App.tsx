import { useCallback, useEffect, useMemo, useState } from "react";
import type { FormEvent } from "react";
import { API_BASE, get, login, logout, me, patch, post } from "./api";
import type { Profile } from "./api";

type Section = "overview" | "universal" | "insights" | "payments" | "ledger" | "orders" | "inventory" | "staff" | "budgets" | "savings" | "safety" | "family" | "agreements" | "alerts" | "audit";
type Row = Record<string, unknown>;

const nav: { id: Section; label: string; icon: string; roles?: string[] }[] = [
  { id: "overview", label: "Overview", icon: "◫" },
  { id: "universal", label: "Universal Money", icon: "◎" },
  { id: "insights", label: "SmartPay insights", icon: "✧", roles: ["owner", "accountant", "auditor"] },
  { id: "payments", label: "Payments", icon: "↗" },
  { id: "ledger", label: "Ledger", icon: "▤", roles: ["owner", "accountant", "auditor"] },
  { id: "orders", label: "Sales orders", icon: "▧", roles: ["owner", "accountant", "auditor", "cashier", "operator"] },
  { id: "inventory", label: "Inventory", icon: "▦", roles: ["owner", "accountant", "auditor", "cashier", "operator"] },
  { id: "staff", label: "Team", icon: "♙", roles: ["owner"] },
  { id: "budgets", label: "Budgets", icon: "◷", roles: ["owner", "accountant", "auditor"] },
  { id: "savings", label: "Savings", icon: "◉" },
  { id: "safety", label: "SafePay", icon: "◇" },
  { id: "family", label: "FamilyBank", icon: "⌂" },
  { id: "agreements", label: "Agreements", icon: "⇄" },
  { id: "alerts", label: "Alerts", icon: "♧" },
  { id: "audit", label: "Audit trail", icon: "◷", roles: ["owner", "accountant", "auditor"] },
];

const endpoints: Record<Exclude<Section, "overview">, string> = {
  universal: "universal-money/summary",
  insights: "smartpay/spending",
  payments: "payments",
  ledger: "ledger/balances",
  orders: "merchant/orders",
  inventory: "merchant/products",
  staff: "staff",
  budgets: "budgets",
  savings: "savings/goals",
  safety: "safepay/assessments",
  family: "family/spaces",
  agreements: "conditional-payments",
  alerts: "notifications",
  audit: "audit/events",
};

function asRows(payload: unknown, section: Section): Row[] {
  if (!payload || typeof payload !== "object") return [];
  const value = payload as Record<string, unknown>;
  const key: Record<string, string> = {
    universal: "currencies", insights: "currencies",
    payments: "payments", ledger: "balances", orders: "orders", inventory: "products",
    staff: "staff", budgets: "budgets", savings: "goals", safety: "assessments",
    family: "family_spaces", agreements: "transactions", alerts: "notifications", audit: "events",
  };
  const raw = value[key[section]];
  if (Array.isArray(raw)) return raw as Row[];
  if (raw && typeof raw === "object" && Array.isArray((raw as Record<string, unknown>).data)) {
    return (raw as { data: Row[] }).data;
  }
  return [];
}

function pretty(value: unknown): string {
  if (value === null || value === undefined || value === "") return "—";
  if (typeof value === "object") return JSON.stringify(value);
  return String(value);
}

function money(minor: unknown, currency: unknown): string {
  const amount = Number(minor || 0) / 100;
  return new Intl.NumberFormat(undefined, { style: "currency", currency: String(currency || "ETB"), maximumFractionDigits: 2 }).format(amount);
}

export default function App() {
  const [token, setToken] = useState(() => sessionStorage.getItem("nexapay_access_token") || "");
  const [profile, setProfile] = useState<Profile | null>(null);
  const [section, setSection] = useState<Section>("overview");
  const [data, setData] = useState<unknown>(null);
  const [overview, setOverview] = useState<Record<string, unknown>>({});
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [notice, setNotice] = useState("");

  const visibleNav = useMemo(() => nav.filter(item => !item.roles || (profile && item.roles.includes(profile.role))), [profile]);

  const clearSession = useCallback(() => {
    sessionStorage.removeItem("nexapay_access_token");
    setToken("");
    setProfile(null);
    setData(null);
  }, []);

  const loadProfile = useCallback(async (accessToken: string) => {
    try {
      const result = await me(accessToken);
      setProfile(result.user);
    } catch {
      clearSession();
    }
  }, [clearSession]);

  useEffect(() => {
    if (token) void loadProfile(token);
  }, [token, loadProfile]);

  const refreshOverview = useCallback(async () => {
    if (!token) return;
    const paths = ["payments", "ledger/balances", "merchant/products", "merchant/orders", "notifications", "universal-money/summary", "smartpay/spending"];
    const values = await Promise.all(paths.map(path => get<Record<string, unknown>>(path, token).catch(() => ({}))));
    setOverview(Object.fromEntries(paths.map((path, index) => [path, values[index]])));
  }, [token]);

  const refreshPage = useCallback(async (current: Section) => {
    if (!token || current === "overview") {
      setData(null);
      return;
    }
    setBusy(true);
    setError("");
    try {
      const result = await get<Record<string, unknown>>(endpoints[current], token);
      setData(result);
    } catch (e) {
      setError(e instanceof Error ? e.message : "Unable to load this section.");
      setData(null);
    } finally {
      setBusy(false);
    }
  }, [token]);

  useEffect(() => {
    if (token && section === "overview") void refreshOverview();
    else if (token) void refreshPage(section);
  }, [token, section, refreshOverview, refreshPage]);

  async function handleLogin(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    setBusy(true); setError("");
    try {
      const result = await login(String(form.get("email")), String(form.get("password")));
      sessionStorage.setItem("nexapay_access_token", result.token);
      setToken(result.token);
      setProfile(result.user);
      setNotice("Secure session started.");
    } catch (e) {
      setError(e instanceof Error ? e.message : "Sign-in failed.");
    } finally { setBusy(false); }
  }

  async function handleLogout() {
    try { if (token) await logout(token); } catch { /* clear local session even if offline */ }
    clearSession();
  }

  async function runAction(action: () => Promise<unknown>, message: string): Promise<unknown> {
    setBusy(true); setError(""); setNotice("");
    try {
      const result = await action();
      setNotice(message);
      if (section === "overview") await refreshOverview(); else await refreshPage(section);
      return result;
    } catch (e) {
      setError(e instanceof Error ? e.message : "Action failed.");
      throw e;
    } finally { setBusy(false); }
  }

  if (!token || !profile) {
    return <div className="login-shell">
      <div className="login-art">
        <div className="brand-mark">N</div>
        <div className="eyebrow">FINANCIAL OPERATIONS PLATFORM</div>
        <h1>One workspace.<br /><em>Clear control.</em></h1>
        <p>Manage the financial operations your organization has connected to NEXAPAY.</p>
        <div className="login-foot">NEXAPAY · ETHIOPIA FIRST</div>
      </div>
      <form className="login-card" onSubmit={handleLogin}>
        <div className="eyebrow">WELCOME BACK</div>
        <h2>Sign in to your workspace</h2>
        <p className="muted">Use your NEXAPAY organization account.</p>
        <label>Email address<input name="email" type="email" autoComplete="username" required placeholder="you@company.com" /></label>
        <label>Password<input name="password" type="password" autoComplete="current-password" required placeholder="Enter your password" /></label>
        {error && <div className="alert error">{error}</div>}
        <button className="primary wide" disabled={busy}>{busy ? "Signing in…" : "Sign in securely"}</button>
        <div className="api-hint">API: {API_BASE}</div>
        <div className="muted tiny">Account registration and invitation acceptance are available in the Android application. This console does not create an organization.</div>
      </form>
    </div>;
  }

  const current = visibleNav.find(item => item.id === section) || visibleNav[0];

  return <div className="app-shell">
    <aside className="sidebar">
      <div className="brand"><div className="brand-mark small">N</div><div><strong>NEXAPAY</strong><span>WORKSPACE</span></div></div>
      <div className="org-chip"><span className="org-dot" />{profile.organization.display_name}</div>
      <nav>{visibleNav.map(item => <button key={item.id} className={section === item.id ? "nav-item active" : "nav-item"} onClick={() => { setSection(item.id); setError(""); setNotice(""); }}><span>{item.icon}</span>{item.label}</button>)}</nav>
      <div className="sidebar-bottom">
        <div className="user-mini"><div className="avatar">{profile.name.slice(0, 1).toUpperCase()}</div><div><strong>{profile.name}</strong><span>{profile.role}</span></div></div>
        <button className="logout" onClick={handleLogout}>↪ Sign out</button>
      </div>
    </aside>
    <main className="main">
      <header className="topbar">
        <div><div className="eyebrow">ORGANIZATION WORKSPACE</div><h1>{current?.label || "Overview"}</h1></div>
        <div className="top-actions"><span className="status-pill"><i /> API connected after sign-in</span><button className="icon-button" onClick={() => section === "overview" ? refreshOverview() : refreshPage(section)}>↻</button></div>
      </header>
      <div className="content">
        {error && <div className="alert error">{error}</div>}
        {notice && <div className="alert success">{notice}</div>}
        {section === "overview" ? <Overview overview={overview} profile={profile} /> :
          <SectionView section={section} data={data} busy={busy} token={token} profile={profile}
            onAction={runAction} onRefresh={() => refreshPage(section)} />}
        <footer>Financial data shown here comes from connected NEXAPAY services. Provider coverage and freshness vary. <span>0.8.0 · Internal testing</span></footer>
      </div>
    </main>
  </div>;
}

function Overview({ overview, profile }: { overview: Record<string, unknown>; profile: Profile }) {
  const payments = asRows(overview.payments, "payments");
  const balances = asRows(overview["ledger/balances"], "ledger");
  const products = asRows(overview["merchant/products"], "inventory");
  const orders = asRows(overview["merchant/orders"], "orders");
  const notifications = overview.notifications as Record<string, unknown> | undefined;
  const unread = Number(notifications?.unread_count || 0);
  const pending = orders.filter(row => ["draft", "confirmed_unpaid"].includes(String(row.status))).length;
  return <div className="page-stack">
    <section className="welcome-row"><div><div className="eyebrow">GOOD DAY</div><h2>{profile.name.split(" ")[0]}, here's your workspace.</h2><p className="muted">A live view of the records available to your organization.</p></div><div className="date-badge">{new Date().toLocaleDateString(undefined, { weekday: "long", day: "numeric", month: "short" })}</div></section>
    <div className="metric-grid">
      <Metric label="Payment records" value={String(payments.length)} hint="Latest page" icon="↗" />
      <Metric label="Ledger accounts" value={String(balances.length)} hint="Current balances" icon="▤" />
      <Metric label="Products" value={String(products.length)} hint="Active inventory" icon="▦" />
      <Metric label="Orders needing action" value={String(pending)} hint="Draft or unpaid" icon="▧" />
      <Metric label="Unread alerts" value={String(unread)} hint="In-app inbox" icon="♧" />
    </div>
    <div className="panel-grid">
      <section className="panel"><div className="panel-head"><div><div className="eyebrow">RECENT ACTIVITY</div><h3>Latest payments</h3></div><span className="subtle">Payment intents</span></div>
        {payments.slice(0, 5).map((row, i) => <div className="list-row" key={String(row.id || i)}><div className="row-icon">↗</div><div className="row-main"><strong>{String(row.merchant_reference || "Payment")}</strong><span>{String(row.created_at || "")}</span></div><div className="row-end"><strong>{money(row.amount_minor, row.currency)}</strong><span className={String(row.status) === "provider_confirmed" ? "tag good" : "tag"}>{String(row.status || "unknown").replaceAll("_", " ")}</span></div></div>)}
        {payments.length === 0 && <Empty text="No payment records available." />}
      </section>
      <section className="panel"><div className="panel-head"><div><div className="eyebrow">FINANCIAL CONTROL</div><h3>Ledger balances</h3></div><span className="subtle">By account</span></div>
        {balances.slice(0, 6).map((row, i) => <div className="list-row" key={String(row.account_code || i)}><div className="row-icon">▤</div><div className="row-main"><strong>{String(row.name || row.account_code)}</strong><span>{String(row.account_type || "")}</span></div><div className="row-end"><strong>{money(Number(row.debit_minor || 0) - Number(row.credit_minor || 0), row.currency)}</strong><span className="subtle">{String(row.currency || "")}</span></div></div>)}
        {balances.length === 0 && <Empty text="No ledger balances available for your role." />}
      </section>
    </div>
    <div className="panel-grid">
      <section className="panel"><div className="panel-head"><div><div className="eyebrow">UNIVERSAL MONEY</div><h3>Provider balance coverage</h3></div></div>
        {(((overview["universal-money/summary"] as Record<string, unknown> | undefined)?.currencies as Row[] | undefined) || []).map((row, i) =>
          <div className="list-row" key={String(row.currency || i)}><div className="row-icon">◎</div><div className="row-main"><strong>{String(row.currency)}</strong><span>{Number(row.current_account_count || 0)} current · {Number(row.unavailable_account_count || 0)} unavailable</span></div><div className="row-end"><strong>{money(row.current_balance_minor, row.currency)}</strong></div></div>)}
        {!(((overview["universal-money/summary"] as Record<string, unknown> | undefined)?.currencies as Row[] | undefined) || []).length && <Empty text="No current provider balances. External adapters are not connected." />}
      </section>
      <section className="panel"><div className="panel-head"><div><div className="eyebrow">SMARTPAY</div><h3>Current period spending</h3></div></div>
        {(((overview["smartpay/spending"] as Record<string, unknown> | undefined)?.currencies as Row[] | undefined) || []).map((row, i) =>
          <div className="list-row" key={String(row.currency || i)}><div className="row-icon">✧</div><div className="row-main"><strong>{String(row.currency)}</strong><span>Income {money(row.income_minor, row.currency)}</span></div><div className="row-end"><strong>{money(row.expenses_minor, row.currency)}</strong><span className="subtle">Expenses</span></div></div>)}
        {!(((overview["smartpay/spending"] as Record<string, unknown> | undefined)?.currencies as Row[] | undefined) || []).length && <Empty text="No posted ledger spending data." />}
      </section>
    </div>
    <div className="notice-strip"><span>i</span><div><strong>Data coverage matters</strong><p>External bank and mobile-money balances are not included unless a certified provider integration has supplied current, authorized data. This overview never invents missing balances.</p></div></div>
  </div>;
}

function Metric({ label, value, hint, icon }: { label: string; value: string; hint: string; icon: string }) {
  return <div className="metric"><div className="metric-top"><span>{label}</span><b>{icon}</b></div><strong>{value}</strong><small>{hint}</small></div>;
}

function SectionView({ section, data, busy, token, profile, onAction, onRefresh }: {
  section: Section; data: unknown; busy: boolean; token: string; profile: Profile;
  onAction: (action: () => Promise<unknown>, message: string) => Promise<unknown>; onRefresh: () => void;
}) {
  const rows = asRows(data, section);
  const [formOpen, setFormOpen] = useState(false);
  const [localError, setLocalError] = useState("");
  const [invitationToken, setInvitationToken] = useState("");
  const [productOptions, setProductOptions] = useState<Row[]>([]);
  const titleMap: Record<string, string> = {
    universal: "Universal Money balance coverage", insights: "SmartPay spending insights", payments: "Payment records", ledger: "Ledger balances", orders: "Sales orders", inventory: "Inventory",
    staff: "Team access", budgets: "Organization budgets", savings: "Savings goals", safety: "SafePay assessments",
    family: "Family spaces", agreements: "Conditional agreements", alerts: "Notifications",
  };
  useEffect(() => {
    if (section === "orders") void get<{ products: Row[] }>("merchant/products", token).then(v => setProductOptions(v.products)).catch(() => setProductOptions([]));
  }, [section, token]);

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const value = (name: string) => String(form.get(name) || "");
    setLocalError("");
    try {
      if (section === "inventory") {
        await onAction(() => post("merchant/products", token, {
          sku: value("sku"), name: value("name"), unit_price_minor: Math.round(Number(value("price")) * 100),
          currency: value("currency") || "ETB", opening_quantity: Number(value("quantity")), low_stock_threshold: 5,
        }), "Product created.");
      } else if (section === "orders") {
        await onAction(() => post("merchant/orders", token, {
          customer_name: value("customer"), customer_email: value("email"),
          items: [{ product_id: value("product"), quantity: Number(value("quantity")) }],
        }), "Sales order draft created.");
      } else if (section === "staff") {
        const result = await onAction(() => post<Record<string, unknown>>("staff/invitations", token, { email: value("email"), role: value("role") }), "Staff invitation created.");
        setInvitationToken(String((result as Record<string, unknown>).invitation_token || ""));
      }
      if (section !== "staff") setFormOpen(false);
    } catch (e) { setLocalError(e instanceof Error ? e.message : "Unable to save."); }
  }

  async function rowAction(row: Row, action: "confirm" | "cancel" | "read" | "pay") {
    const id = String(row.id || "");
    if (!id) return;
    try {
      if (action === "confirm") await onAction(() => post(`merchant/orders/${id}/confirm`, token, {}), "Order confirmed and stock reserved.");
      if (action === "cancel") {
        const path = section === "orders" ? `merchant/orders/${id}/cancel` : "";
        if (path) await onAction(() => post(path, token, {}), "Order cancelled.");
      }
      if (action === "read") await onAction(() => patch(`notifications/${id}/read`, token, {}), "Notification marked as read.");
      if (action === "pay") {
        const customerName = String(row.customer_name || "Customer").trim().split(/\\s+/);
        const idempotencyKey = crypto.randomUUID?.() || `web-${Date.now()}-${Math.random().toString(36).slice(2)}`;
        const result = await onAction(() => post<Record<string, unknown>>("payments/checkout", token, {
          amount_minor: Number(row.total_minor),
          currency: String(row.currency || "ETB"),
          customer: {
            first_name: customerName[0] || "Customer",
            last_name: customerName.slice(1).join(" ") || "Customer",
            email: String(row.customer_email),
          },
          sales_order_id: id,
          idempotency_key: idempotencyKey,
          description: `Sales order ${String(row.order_number || id)}`,
        }), "Chapa test checkout created.");
        const payment = (result as Record<string, unknown>).payment as Record<string, unknown> | undefined;
        const url = String(payment?.checkout_url || "");
        if (url.startsWith("https://")) window.location.assign(url);
      }
    } catch { /* Error is displayed by the workspace shell. */ }
  }

  const canCreate = (section === "inventory" && ["owner", "accountant", "cashier"].includes(profile.role))
    || (section === "orders" && ["owner", "accountant", "cashier"].includes(profile.role))
    || (section === "staff" && profile.role === "owner");

  return <div className="page-stack">
    <section className="section-heading"><div><div className="eyebrow">OPERATIONS</div><h2>{titleMap[section] || "Workspace"}</h2><p className="muted">Organization-scoped records returned by the NEXAPAY API.</p></div>
      <div className="button-row">{canCreate && <button className="primary" onClick={() => setFormOpen(v => !v)}>{formOpen ? "Close form" : "+ New"}</button>}<button className="secondary" onClick={onRefresh}>Refresh</button></div>
    </section>
    {formOpen && <form className="form-panel" onSubmit={submit}>
      {section === "inventory" && <><div className="form-grid"><label>SKU<input name="sku" required maxLength={64} /></label><label>Product name<input name="name" required /></label><label>Unit price (ETB)<input name="price" type="number" min="0" step="0.01" required /></label><label>Opening quantity<input name="quantity" type="number" min="0" step="1" required /></label></div><button className="primary">Create product</button></>}
      {section === "orders" && <><div className="form-grid"><label>Customer name<input name="customer" required /></label><label>Customer email<input name="email" type="email" required /></label><label>Product<select name="product" required>{productOptions.map(p => <option key={String(p.id)} value={String(p.id)}>{String(p.sku)} · {String(p.name)} ({String(p.quantity_on_hand)} available)</option>)}</select></label><label>Quantity<input name="quantity" type="number" min="1" step="1" defaultValue="1" required /></label></div><button className="primary">Create order draft</button></>}
      {section === "staff" && <><div className="form-grid"><label>Email<input name="email" type="email" required /></label><label>Role<select name="role"><option value="accountant">Accountant</option><option value="cashier">Cashier</option><option value="auditor">Auditor</option></select></label></div><button className="primary">Invite staff</button>{invitationToken && <div className="token-box"><strong>One-time invitation token · expires in 48 hours</strong><code>{invitationToken}</code><button type="button" className="secondary small" onClick={() => navigator.clipboard.writeText(invitationToken)}>Copy token</button></div>}</>}
      {localError && <div className="alert error">{localError}</div>}
    </form>}
    {busy && <div className="loading-line">Loading current records…</div>}
    {!busy && rows.length === 0 && <div className="panel"><Empty text="No records returned for this section, or your role does not have access." /></div>}
    {rows.length > 0 && <div className="record-grid">{rows.map((row, i) => <RecordCard key={String(row.id || row.order_number || i)} row={row} section={section} onAction={rowAction} />)}</div>}
    {section === "agreements" && <div className="notice-strip"><span>!</span><div><strong>Agreement records only</strong><p>NEXAPAY does not hold or release funds. An authorized escrow partner is not connected.</p></div></div>}
    {section === "audit" && <div className="notice-strip"><span>◷</span><div><strong>Append-only audit history</strong><p>Events are organization-scoped and read-only. Sensitive credentials are redacted; audit rows cannot be edited or deleted through the application.</p></div></div>}
    {section === "family" && <div className="notice-strip"><span>i</span><div><strong>Family budgeting only</strong><p>Family spaces do not create deposit accounts or move money.</p></div></div>}
  </div>;
}

function RecordCard({ row, section, onAction }: { row: Row; section: Section; onAction: (row: Row, action: "confirm" | "cancel" | "read" | "pay") => void }) {
  const primary = String(row.name || row.title || row.event_type || row.order_number || row.merchant_reference || row.account_code || row.category || row.currency || row.id || "Record");
  const status = String(row.status || row.partner_funding_status || "");
  const important = ["amount_minor", "total_minor", "budget_amount_minor", "target_amount_minor", "current_balance_minor", "expenses_minor"].find(key => row[key] !== undefined);
  const currency = String(row.currency || "ETB");
  return <article className="record-card">
    <div className="record-top"><div className="record-icon">{section === "payments" ? "↗" : section === "orders" ? "▧" : section === "alerts" ? "♧" : "◈"}</div><span className={status.includes("confirm") || status === "active" || status === "payment_confirmed" ? "tag good" : "tag"}>{status.replaceAll("_", " ") || section}</span></div>
    <h3>{primary}</h3>
    {important && <strong className="record-amount">{money(row[important], currency)}</strong>}
    <div className="record-meta">
      {Object.entries(row).filter(([key, value]) => !["id", "name", "title", "order_number", "merchant_reference", "amount_minor", "total_minor", "budget_amount_minor", "target_amount_minor", "status", "items", "entries", "members", "budgets", "terms", "data"].includes(key) && (typeof value !== "object" || value === null)).slice(0, 4).map(([key, value]) => <div key={key}><span>{key.replaceAll("_", " ")}</span><b>{pretty(value)}</b></div>)}
    </div>
    {section === "orders" && status === "draft" && <div className="button-row"><button className="primary small" onClick={() => onAction(row, "confirm")}>Confirm & reserve</button><button className="secondary small" onClick={() => onAction(row, "cancel")}>Cancel</button></div>}
    {section === "orders" && status === "confirmed_unpaid" && <button className="secondary small" onClick={() => onAction(row, "cancel")}>Cancel unpaid order</button>}
    {section === "orders" && status === "confirmed_unpaid" && Boolean(row.customer_email) && <button className="primary small" onClick={() => onAction(row, "pay")}>Pay with Chapa test checkout</button>}
    {section === "alerts" && !row.read_at && <button className="secondary small" onClick={() => onAction(row, "read")}>Mark as read</button>}
    {Array.isArray(row.terms) && <ul className="terms">{(row.terms as unknown[]).slice(0, 3).map((term, i) => <li key={i}>{String(term)}</li>)}</ul>}
    {section === "audit" && typeof row.metadata === "object" && row.metadata !== null && <pre className="metadata-block">{JSON.stringify(row.metadata, null, 2)}</pre>}
    {Array.isArray(row.items) && <div className="subtle">{(row.items as unknown[]).length} line item(s)</div>}
  </article>;
}

function Empty({ text }: { text: string }) {
  return <div className="empty"><span>◌</span><p>{text}</p></div>;
}
