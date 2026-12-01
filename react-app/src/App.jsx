import { useEffect, useMemo, useState } from "react";
import "./App.css";

const APP_BASE = `/${window.location.pathname.split("/").filter(Boolean)[0] || "LostAndFound"}`;
const page = (path) => `${APP_BASE}/${path}`;

const initialStats = {
  lost_reports: 0,
  found_reports: 0,
  total_claims: 0,
  pending_claims: 0,
  available_found_items: 0,
};

function Icon({ name, size = 20 }) {
  const paths = {
    search: <><circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 4.5 4.5" /></>,
    lost: <><path d="M4 8h16v12H4zM8 8l1.5-3h5L16 8" /><circle cx="12" cy="14" r="2.5" /></>,
    found: <><path d="M4 20V9l8-5 8 5v11M9 20v-6h6v6" /><path d="m3 9 9-6 9 6" /></>,
    claim: <><path d="M7 12.5 10.2 16l6.8-8" /><path d="m12 3 2.4 1.2 2.7-.1 1.2 2.4 2.2 1.6-.7 2.6.7 2.6-2.2 1.6-1.2 2.4-2.7-.1L12 18.5l-2.4-1.2-2.7.1-1.2-2.4-2.2-1.6.7-2.6-.7-2.6 2.2-1.6 1.2-2.4 2.7.1L12 3Z" /></>,
    box: <><path d="m4 7 8-4 8 4v10l-8 4-8-4V7Z" /><path d="m4.5 7.3 7.5 4 7.5-4M12 11.5V21" /></>,
    arrow: <><path d="M5 12h14M13 6l6 6-6 6" /></>,
    pin: <><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" /><circle cx="12" cy="10" r="2" /></>,
    clock: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
    logout: <><path d="M10 17l5-5-5-5M15 12H3" /><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" /></>,
    chevron: <path d="m9 18 6-6-6-6" />,
  };

  return <svg aria-hidden="true" width={size} height={size} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">{paths[name]}</svg>;
}

function formatDate(value) {
  if (!value) return "Recently reported";
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return value;
  return new Intl.DateTimeFormat("en", { month: "short", day: "numeric" }).format(date);
}

function App() {
  const [items, setItems] = useState([]);
  const [student, setStudent] = useState({ name: "Student", email: "" });
  const [stats, setStats] = useState(initialStats);
  const [loading, setLoading] = useState(true);
  const [dashboardError, setDashboardError] = useState("");
  const [search, setSearch] = useState("");

  useEffect(() => {
    fetch(page("api/dashboard.php"), { credentials: "include" })
      .then((response) => {
        if (!response.ok) throw new Error("Could not load your dashboard.");
        return response.json();
      })
      .then((data) => {
        if (!data.success) throw new Error(data.message || "Could not load your dashboard.");
        setStudent(data.student || { name: "Student", email: "" });
        setStats({ ...initialStats, ...(data.stats || {}) });
      })
      .catch((error) => {
        console.error(error);
        setDashboardError("We couldn’t load your activity right now. You can still use the portal below.");
      });

    fetch(page("api/get_items.php"), { credentials: "include" })
      .then((response) => {
        if (!response.ok) throw new Error("Could not fetch recent reports.");
        return response.json();
      })
      .then((data) => {
        if (data.success) setItems(data.items || []);
      })
      .catch((error) => console.error(error))
      .finally(() => setLoading(false));
  }, []);

  const filteredItems = useMemo(() => {
    const query = search.trim().toLowerCase();
    const recent = [...items].slice(0, 6);
    if (!query) return recent;
    return recent.filter((item) => `${item.item_name || ""} ${item.description || ""} ${item.category || ""} ${item.location || ""}`.toLowerCase().includes(query));
  }, [items, search]);

  const goTo = (path) => { window.location.href = page(path); };
  const greeting = new Date().getHours() < 12 ? "Good morning" : new Date().getHours() < 17 ? "Good afternoon" : "Good evening";

  const metrics = [
    { label: "Lost reports", value: stats.lost_reports, icon: "lost", tone: "coral", note: "Your missing items", link: "student/my_reports.php" },
    { label: "Found reports", value: stats.found_reports, icon: "found", tone: "green", note: "Things you’ve shared", link: "student/my_reports.php" },
    { label: "My claims", value: stats.total_claims, icon: "claim", tone: "violet", note: `${stats.pending_claims || 0} awaiting review`, link: "student/my_claims.php" },
    { label: "Found on campus", value: stats.available_found_items, icon: "box", tone: "gold", note: "Available to claim", link: "student/found_items.php" },
  ];

  return (
    <div className="dashboard-app">
      <header className="dashboard-header">
        <a className="dashboard-brand" href={`${APP_BASE}/`} aria-label="CampusKeep dashboard">
          <span className="dashboard-brand-mark"><Icon name="box" size={21} /></span>
          <span>Lost &amp; Found<small>Campus portal</small></span>
        </a>
        <nav className="dashboard-nav" aria-label="Student navigation">
          <a className="selected" href={`${APP_BASE}/`}>Overview</a>
          <a href={page("student/search.php")}>Browse items</a>
          <a href={page("student/my_reports.php")}>My reports</a>
          <a href={page("student/my_claims.php")}>My claims</a>
        </nav>
        <div className="header-profile">
          <span className="profile-avatar">{(student.name || "S").charAt(0).toUpperCase()}</span>
          <span className="profile-name">{student.name || "Student"}</span>
          <button className="logout-button" onClick={() => goTo("logout.php")} aria-label="Log out" title="Log out"><Icon name="logout" size={18} /></button>
        </div>
      </header>

      <main className="dashboard-main">
        <section className="dashboard-hero">
          <div className="hero-content">
            <span className="hero-kicker"><i /> YOUR CAMPUS, A LITTLE MORE CONNECTED</span>
            <h1>{greeting}, {student.name?.split(" ")[0] || "there"}.</h1>
            <p>Let’s help your belongings find their way back. Search reports, share a find, or check on a claim.</p>
            <div className="hero-actions">
              <button className="primary-action" onClick={() => goTo("student/report_lost.php")}>Report a lost item <Icon name="arrow" size={17} /></button>
              <button className="hero-link" onClick={() => goTo("student/search.php")}>Browse reports <Icon name="chevron" size={16} /></button>
            </div>
          </div>
          <div className="hero-visual" aria-hidden="true">
            <div className="hero-sun" />
            <div className="hero-card card-back"><span className="mini-symbol">✳</span></div>
            <div className="hero-card card-front"><span className="card-label">A GOOD THING, FOUND</span><div className="illustrated-bag"><i /><b /></div><span className="card-caption">One step closer to home</span></div>
            <span className="hero-star star-one">✦</span><span className="hero-star star-two">✳</span>
          </div>
          <div className="hero-bottom-note"><span>01</span> Find it. Report it. Reunite.</div>
        </section>

        {dashboardError && <div className="dashboard-notice" role="status">{dashboardError}</div>}

        <section className="metrics-section" aria-label="Your portal activity">
          <div className="section-heading dashboard-section-heading"><div><span className="section-overline">YOUR ACTIVITY</span><h2>A quick look at your portal</h2></div><a className="subtle-link" href={page("student/my_reports.php")}>See all activity <Icon name="arrow" size={15} /></a></div>
          <div className="metrics-grid">
            {metrics.map((metric) => <a className="metric-card" href={page(metric.link)} key={metric.label}>
              <span className={`metric-icon ${metric.tone}`}><Icon name={metric.icon} size={20} /></span>
              <span className="metric-label">{metric.label}</span>
              <strong className="metric-value">{metric.value || 0}</strong>
              <span className="metric-note">{metric.note}</span>
              <span className="metric-arrow"><Icon name="arrow" size={15} /></span>
            </a>)}
          </div>
        </section>

        <section className="quick-section">
          <div className="section-heading dashboard-section-heading"><div><span className="section-overline">WHAT DO YOU NEED?</span><h2>Make your next move</h2></div></div>
          <div className="quick-grid">
            <button className="quick-card quick-lost" onClick={() => goTo("student/report_lost.php")}><span className="quick-icon"><Icon name="search" size={21} /></span><span className="quick-copy"><strong>I lost something</strong><small>Tell the campus what to look for.</small></span><span className="quick-arrow"><Icon name="arrow" size={17} /></span></button>
            <button className="quick-card quick-found" onClick={() => goTo("student/report_found.php")}><span className="quick-icon"><Icon name="found" size={21} /></span><span className="quick-copy"><strong>I found something</strong><small>Help it find its way to its owner.</small></span><span className="quick-arrow"><Icon name="arrow" size={17} /></span></button>
            <button className="quick-card quick-browse" onClick={() => goTo("student/found_items.php")}><span className="quick-icon"><Icon name="box" size={21} /></span><span className="quick-copy"><strong>Browse found items</strong><small>Take a look at what’s been handed in.</small></span><span className="quick-arrow"><Icon name="arrow" size={17} /></span></button>
          </div>
        </section>

        <section className="recent-section">
          <div className="section-heading dashboard-section-heading recent-heading"><div><span className="section-overline">FRESH FROM THE COMMUNITY</span><h2>Recently reported</h2><p>New lost-item reports from around campus.</p></div><a className="subtle-link" href={page("student/search.php")}>Browse all items <Icon name="arrow" size={15} /></a></div>
          <form className="dashboard-search" onSubmit={(event) => { event.preventDefault(); goTo(`student/search.php${search.trim() ? `?search=${encodeURIComponent(search.trim())}` : ""}`); }}>
            <Icon name="search" size={19} /><input aria-label="Search reports" value={search} onChange={(event) => setSearch(event.target.value)} placeholder="Search by item, category or location" /><button type="submit">Search</button>
          </form>
          <div className="recent-grid">
            {loading && <div className="recent-empty">Finding the latest reports…</div>}
            {!loading && filteredItems.length === 0 && <div className="recent-empty">{search ? "No recent report matches that search." : "No reports to show just yet. Check back soon."}</div>}
            {!loading && filteredItems.map((item) => <article className="report-card" key={item.id}>
              <div className={`report-art ${String(item.status || "lost").toLowerCase() === "found" ? "report-art-found" : "report-art-lost"}`}><span><Icon name={String(item.status || "lost").toLowerCase() === "found" ? "found" : "lost"} size={27} /></span><small>{item.category || "CAMPUS ITEM"}</small></div>
              <div className="report-info"><div className="report-topline"><span className={`status-pill ${String(item.status || "lost").toLowerCase() === "found" ? "status-found" : "status-lost"}`}>{item.status || "Lost"}</span><span className="report-date"><Icon name="clock" size={13} />{formatDate(item.created_at)}</span></div><h3>{item.item_name || "Unlisted item"}</h3><p><Icon name="pin" size={14} />{item.location || "Location not specified"}</p></div>
            </article>)}
          </div>
        </section>

        <section className="dashboard-help"><span className="help-icon"><Icon name="claim" size={21} /></span><div><span className="section-overline">CLAIMING AN ITEM?</span><h2>Keep an eye on your claim status</h2><p>Open My Claims to check requests and review updates.</p></div><a className="help-button" href={page("student/my_claims.php")}>View my claims <Icon name="arrow" size={16} /></a></section>
      </main>

      <footer className="dashboard-footer"><a className="footer-wordmark" href={`${APP_BASE}/`}><span className="dashboard-brand-mark"><Icon name="box" size={18} /></span> Lost &amp; Found Portal <i>·</i> CampusKeep</a><span>Helping campus belongings find their way home.</span></footer>
    </div>
  );
}

export default App;
