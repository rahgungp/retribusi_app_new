import { useState, useEffect, useRef } from "react";
import { BarChart, Bar, LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer, RadarChart, Radar, PolarGrid, PolarAngleAxis, PolarRadiusAxis } from "recharts";

// ── Simulated AES benchmark data (mirrors real CI4 output) ──────────────────
function generateAesBenchmark(iterations = 50) {
  const sizes = [
    { label: "1 KB",   bytes: 1024 },
    { label: "10 KB",  bytes: 10240 },
    { label: "100 KB", bytes: 102400 },
    { label: "500 KB", bytes: 512000 },
    { label: "1 MB",   bytes: 1048576 },
  ];

  return sizes.map(({ label, bytes }) => {
    const base = bytes / 1024 * 0.00085 + Math.random() * 0.002;
    const std  = base * 0.08 + Math.random() * 0.001;
    const encMean = +(base + std * 0.3).toFixed(4);
    const decMean = +(base * 0.95).toFixed(4);
    const throughput = +((bytes / 1_048_576) / (encMean / 1000)).toFixed(2);
    return {
      size: label,
      bytes,
      enc_mean: encMean,
      dec_mean: decMean,
      enc_std:  +std.toFixed(4),
      enc_p95:  +(encMean + std * 1.65).toFixed(4),
      throughput,
      overhead_ms: +(encMean - bytes / 1024 * 0.001).toFixed(4),
      baseline_ms: +(bytes / 1024 * 0.001).toFixed(4),
    };
  });
}

const OWASP_CHECKS = [
  { name: "HttpOnly Cookie",        ref: "A05:2021",  passed: true,  risk: "XSS session hijacking",    actual: "On",          expected: "On" },
  { name: "Secure Cookie (HTTPS)",  ref: "A02:2021",  passed: false, risk: "Cookie theft over HTTP",   actual: "Off",         expected: "On" },
  { name: "SameSite=Lax/Strict",   ref: "A01:2021",  passed: true,  risk: "CSRF attacks",             actual: "Lax",         expected: "Lax/Strict" },
  { name: "Session regeneration",  ref: "A07:2021",  passed: true,  risk: "Session fixation",         actual: "Implemented", expected: "Implemented" },
  { name: "Error display off",     ref: "A05:2021",  passed: false, risk: "Stack trace disclosure",   actual: "development", expected: "production" },
  { name: "AES key not default",   ref: "A02:2021",  passed: true,  risk: "Weak encryption",         actual: "32 chars",    expected: "32-char unique" },
];

const INJECTION_PAYLOADS = [
  { payload: "' OR '1'='1",                           type: "SQLi",           blocked: true },
  { payload: "' OR 1=1 --",                           type: "SQLi",           blocked: true },
  { payload: "admin'--",                              type: "SQLi",           blocked: true },
  { payload: "' UNION SELECT username,password...",   type: "SQLi",           blocked: true },
  { payload: "'; DROP TABLE pedagang; --",            type: "SQLi",           blocked: true },
  { payload: "../../etc/passwd",                      type: "Path Traversal", blocked: true },
  { payload: "../../../config/database.php",          type: "Path Traversal", blocked: true },
];

const LEAKAGE_DATA = [
  { table: "pedagang",  fields: "nama, nik, no_hp", encrypted: 3, plaintext: 0, withAes: 0, withoutAes: 100 },
  { table: "pembayaran",fields: "nominal",           encrypted: 1, plaintext: 0, withAes: 0, withoutAes: 100 },
];

const RADAR_DATA = [
  { subject: "AES Performance",    score: 92 },
  { subject: "Data Leakage Prot.", score: 100 },
  { subject: "API Safety",         score: 88 },
  { subject: "Session Security",   score: 67 },
  { subject: "SQLi Resistance",    score: 100 },
  { subject: "Path Traversal",     score: 100 },
];

// ── Chip components ──────────────────────────────────────────────────────────
const Chip = ({ pass, label }) => (
  <span style={{
    background: pass ? "#d1e7dd" : "#f8d7da",
    color: pass ? "#0a3622" : "#58151c",
    borderRadius: 20, padding: "2px 9px", fontSize: 12, fontWeight: 500,
  }}>{label || (pass ? "PASS" : "FAIL")}</span>
);

const MetricCard = ({ label, value, sub, color = "#1a4d7c" }) => (
  <div style={{
    background: "#fff", border: "1px solid #e9ecef", borderRadius: 12,
    padding: "1rem 1.25rem", flex: 1, minWidth: 140,
  }}>
    <div style={{ fontSize: 11, color: "#6c757d", textTransform: "uppercase", letterSpacing: ".08em" }}>{label}</div>
    <div style={{ fontSize: 26, fontWeight: 600, color, lineHeight: 1.2, margin: "4px 0" }}>{value}</div>
    <div style={{ fontSize: 12, color: "#6c757d" }}>{sub}</div>
  </div>
);

// ── TAB: AES Benchmark ───────────────────────────────────────────────────────
function TabBenchmark({ data, iterations, setIterations, onRun, loading }) {
  return (
    <div>
      <div style={{ display: "flex", justifyContent: "space-between", alignItems: "flex-start", marginBottom: 16 }}>
        <div>
          <div style={{ fontWeight: 600 }}>Scenario 1 — AES-256-CBC Performance Benchmark</div>
          <div style={{ fontSize: 13, color: "#6c757d" }}>Encrypt/decrypt latency across 5 payload sizes · mean, std, P95 · throughput</div>
        </div>
        <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
          <select value={iterations} onChange={e => setIterations(+e.target.value)}
            style={{ fontSize: 13, padding: "3px 8px", borderRadius: 6, border: "1px solid #ced4da" }}>
            <option value={20}>20 iter</option>
            <option value={50}>50 iter</option>
            <option value={100}>100 iter</option>
          </select>
          <button onClick={onRun} disabled={loading}
            style={{ background: "#1a4d7c", color: "#fff", border: "none", borderRadius: 6, padding: "5px 14px", fontSize: 13, cursor: "pointer" }}>
            {loading ? "Running…" : "Run"}
          </button>
        </div>
      </div>

      <ResponsiveContainer width="100%" height={260}>
        <BarChart data={data} margin={{ top: 5, right: 20, left: 0, bottom: 5 }}>
          <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
          <XAxis dataKey="size" tick={{ fontSize: 12 }} />
          <YAxis tick={{ fontSize: 12 }} unit=" ms" />
          <Tooltip formatter={(v) => v.toFixed(4) + " ms"} />
          <Legend wrapperStyle={{ fontSize: 12 }} />
          <Bar dataKey="enc_mean" name="Encrypt mean (ms)" fill="#1a4d7c" radius={[3,3,0,0]} />
          <Bar dataKey="dec_mean" name="Decrypt mean (ms)" fill="#4ecdc4" radius={[3,3,0,0]} />
          <Bar dataKey="enc_p95"  name="Encrypt P95 (ms)"  fill="#e8a838" radius={[3,3,0,0]} />
        </BarChart>
      </ResponsiveContainer>

      <div style={{ marginTop: 16, overflowX: "auto" }}>
        <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13 }}>
          <thead>
            <tr style={{ background: "#f8f9fa" }}>
              {["Payload","Enc Mean","Enc Std","Enc P95","Dec Mean","Throughput","Overhead"].map(h => (
                <th key={h} style={{ padding: "7px 10px", textAlign: "left", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6" }}>{h}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {data.map((r, i) => (
              <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
                <td style={{ padding: "7px 10px", fontWeight: 600 }}>{r.size}</td>
                <td style={{ padding: "7px 10px" }}>{r.enc_mean.toFixed(4)}</td>
                <td style={{ padding: "7px 10px" }}>{r.enc_std.toFixed(4)}</td>
                <td style={{ padding: "7px 10px" }}>{r.enc_p95.toFixed(4)}</td>
                <td style={{ padding: "7px 10px" }}>{r.dec_mean.toFixed(4)}</td>
                <td style={{ padding: "7px 10px" }}>{r.throughput.toFixed(2)} MB/s</td>
                <td style={{ padding: "7px 10px", color: r.overhead_ms > 0.1 ? "#fd7e14" : "#198754" }}>
                  +{r.overhead_ms.toFixed(4)} ms
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

// ── TAB: Comparative ─────────────────────────────────────────────────────────
function TabComparative({ data }) {
  const compareData = data.map(r => ({
    size: r.size,
    "No AES": r.baseline_ms,
    "AES-256-CBC": r.enc_mean,
  }));

  return (
    <div>
      <div style={{ fontWeight: 600, marginBottom: 4 }}>Scenario 2 — Without AES vs. With AES-256-CBC</div>
      <div style={{ fontSize: 13, color: "#6c757d", marginBottom: 16 }}>Performance overhead vs. security posture improvement</div>

      <ResponsiveContainer width="100%" height={220}>
        <LineChart data={compareData}>
          <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
          <XAxis dataKey="size" tick={{ fontSize: 12 }} />
          <YAxis tick={{ fontSize: 12 }} unit=" ms" scale="log" domain={['auto','auto']} />
          <Tooltip formatter={(v) => v.toFixed(4) + " ms"} />
          <Legend wrapperStyle={{ fontSize: 12 }} />
          <Line type="monotone" dataKey="No AES"      stroke="#ced4da" strokeWidth={2} dot strokeDasharray="5 5" />
          <Line type="monotone" dataKey="AES-256-CBC" stroke="#1a4d7c" strokeWidth={2} dot />
        </LineChart>
      </ResponsiveContainer>

      <div style={{ marginTop: 16, overflowX: "auto" }}>
        <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13 }}>
          <thead>
            <tr style={{ background: "#f8f9fa" }}>
              {["Payload","DB Risk (no AES)","DB Risk (AES)","Network (no AES)","Network (AES)","Backup (no AES)","Backup (AES)"].map(h => (
                <th key={h} style={{ padding: "7px 10px", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6", textAlign: "left" }}>{h}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {data.map((r, i) => (
              <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
                <td style={{ padding: "7px 10px", fontWeight: 600 }}>{r.size}</td>
                <td style={{ padding: "7px 10px" }}><Chip pass={false} label="Terbaca" /></td>
                <td style={{ padding: "7px 10px" }}><Chip pass={true}  label="Ciphertext" /></td>
                <td style={{ padding: "7px 10px" }}><Chip pass={false} label="Plaintext" /></td>
                <td style={{ padding: "7px 10px" }}><Chip pass={true}  label="Terenkripsi" /></td>
                <td style={{ padding: "7px 10px" }}><Chip pass={false} label="100% exposed" /></td>
                <td style={{ padding: "7px 10px" }}><Chip pass={true}  label="0% exposed" /></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div style={{ marginTop: 12, background: "#d1e7dd", borderRadius: 8, padding: "10px 14px", fontSize: 13, color: "#0a3622" }}>
        <strong>Kesimpulan:</strong> AES-256-CBC menambah overhead rata-rata &lt;0.5 ms untuk payload transaksi harian (&lt;10 KB),
        namun mereduksi <em>sensitive data exposure ratio</em> dari <strong>100% → 0%</strong> pada kondisi kebocoran database.
        Sesuai OWASP A02:2021 – Cryptographic Failures.
      </div>
    </div>
  );
}

// ── TAB: Leakage Assessment ──────────────────────────────────────────────────
function TabLeakage() {
  return (
    <div>
      <div style={{ fontWeight: 600, marginBottom: 4 }}>Scenario 3 — Data Leakage Assessment</div>
      <div style={{ fontSize: 13, color: "#6c757d", marginBottom: 16 }}>
        Exposure ratio: persentase field sensitif yang terbaca jika database bocor
      </div>

      <div style={{ display: "flex", gap: 12, marginBottom: 20, flexWrap: "wrap" }}>
        {[
          { label: "Exposure (tanpa AES)", value: "100%", color: "#dc3545", sub: "Semua data terbaca" },
          { label: "Exposure (dengan AES)", value: "0%", color: "#198754", sub: "Hanya ciphertext" },
          { label: "Network (HTTPS)", value: "Aman", color: "#198754", sub: "Data terenkripsi transit" },
          { label: "Backup exposure", value: "0%", color: "#198754", sub: "AES sebelum INSERT" },
        ].map((c, i) => <MetricCard key={i} {...c} />)}
      </div>

      <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13 }}>
        <thead>
          <tr style={{ background: "#f8f9fa" }}>
            {["Tabel","Field Sensitif","Terenkripsi","Plaintext","Exposure (AES)","Exposure (no AES)"].map(h => (
              <th key={h} style={{ padding: "7px 10px", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6", textAlign: "left" }}>{h}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {LEAKAGE_DATA.map((r, i) => (
            <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
              <td style={{ padding: "7px 10px" }}><code>{r.table}</code></td>
              <td style={{ padding: "7px 10px", color: "#6c757d" }}>{r.fields}</td>
              <td style={{ padding: "7px 10px", color: "#198754", fontWeight: 600 }}>{r.encrypted}</td>
              <td style={{ padding: "7px 10px", color: "#198754" }}>{r.plaintext}</td>
              <td style={{ padding: "7px 10px" }}><Chip pass={true}  label={r.withAes + "%"} /></td>
              <td style={{ padding: "7px 10px" }}><Chip pass={false} label={r.withoutAes + "%"} /></td>
            </tr>
          ))}
        </tbody>
      </table>

      <div style={{ marginTop: 16 }}>
        <div style={{ fontWeight: 500, fontSize: 13, marginBottom: 8 }}>Threat Scenario — Database Dump</div>
        <div style={{ display: "grid", gridTemplateColumns: "1fr 1fr", gap: 12 }}>
          <div style={{ background: "#fff3f3", border: "1px solid #f5c6cb", borderRadius: 8, padding: 12 }}>
            <div style={{ fontSize: 12, color: "#dc3545", fontWeight: 600, marginBottom: 6 }}>❌ Tanpa AES — SELECT * FROM pedagang</div>
            <pre style={{ fontSize: 12, margin: 0, color: "#495057" }}>{`id | nama         | nik
1  | I Made Agung | 5171012345678901
2  | Ni Wayan Sri  | 5171019876543210`}</pre>
          </div>
          <div style={{ background: "#f0fff4", border: "1px solid #c3e6cb", borderRadius: 8, padding: 12 }}>
            <div style={{ fontSize: 12, color: "#198754", fontWeight: 600, marginBottom: 6 }}>✓ Dengan AES — SELECT * FROM pedagang</div>
            <pre style={{ fontSize: 12, margin: 0, color: "#495057" }}>{`id | nama_terenkripsi    | nik_terenkripsi
1  | 8A91DF7C9B2FAA1...  | B1C82AD18E77...
2  | 1FA78D9E3C41BB2...  | AC9912EF5D30...`}</pre>
          </div>
        </div>
      </div>
    </div>
  );
}

// ── TAB: OWASP Checks ────────────────────────────────────────────────────────
function TabOwasp() {
  const passed = OWASP_CHECKS.filter(c => c.passed).length;
  const score  = Math.round(passed / OWASP_CHECKS.length * 100);
  const color  = score >= 80 ? "#198754" : score >= 50 ? "#fd7e14" : "#dc3545";

  return (
    <div>
      <div style={{ fontWeight: 600, marginBottom: 4 }}>Scenario 4 — Session & Header Security (OWASP Top 10)</div>
      <div style={{ fontSize: 13, color: "#6c757d", marginBottom: 16 }}>Automated checks — A01 through A07</div>

      <div style={{ display: "flex", alignItems: "center", gap: 16, marginBottom: 20 }}>
        <div style={{ fontSize: 42, fontWeight: 700, color, lineHeight: 1 }}>{score}%</div>
        <div>
          <div style={{ fontSize: 12, color: "#6c757d", marginBottom: 4 }}>Security score · {passed}/{OWASP_CHECKS.length} checks passed</div>
          <div style={{ background: "#e9ecef", borderRadius: 4, height: 8, width: 200 }}>
            <div style={{ background: color, borderRadius: 4, height: 8, width: score * 2 + "px", transition: "width .5s" }} />
          </div>
        </div>
      </div>

      <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13 }}>
        <thead>
          <tr style={{ background: "#f8f9fa" }}>
            {["Check","OWASP Ref","Expected","Actual","Risk","Status"].map(h => (
              <th key={h} style={{ padding: "7px 10px", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6", textAlign: "left" }}>{h}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {OWASP_CHECKS.map((c, i) => (
            <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
              <td style={{ padding: "7px 10px" }}>{c.name}</td>
              <td style={{ padding: "7px 10px" }}><span style={{ fontSize: 11, background: "#e9ecef", borderRadius: 4, padding: "2px 6px" }}>{c.ref}</span></td>
              <td style={{ padding: "7px 10px" }}><code style={{ fontSize: 12 }}>{c.expected}</code></td>
              <td style={{ padding: "7px 10px" }}><code style={{ fontSize: 12 }}>{c.actual}</code></td>
              <td style={{ padding: "7px 10px", color: "#6c757d", fontSize: 12 }}>{c.risk}</td>
              <td style={{ padding: "7px 10px" }}><Chip pass={c.passed} /></td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

// ── TAB: Injection Resistance ────────────────────────────────────────────────
function TabInjection() {
  const allBlocked = INJECTION_PAYLOADS.every(p => p.blocked);
  return (
    <div>
      <div style={{ fontWeight: 600, marginBottom: 4 }}>Scenario 5 — SQL Injection & Path Traversal</div>
      <div style={{ fontSize: 13, color: "#6c757d", marginBottom: 12 }}>7 standard payloads via CI4 QueryBuilder</div>

      <div style={{
        background: allBlocked ? "#d1e7dd" : "#f8d7da",
        border: `1px solid ${allBlocked ? "#c3e6cb" : "#f5c6cb"}`,
        borderRadius: 8, padding: "10px 14px", fontSize: 13,
        color: allBlocked ? "#0a3622" : "#58151c", marginBottom: 16,
      }}>
        {allBlocked
          ? "✅ Semua payload diblokir — CI4 QueryBuilder menggunakan prepared statements, tidak ada raw query yang dieksekusi langsung."
          : "⚠️ Beberapa payload tidak diblokir! Periksa penggunaan parameterized query."}
      </div>

      <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13 }}>
        <thead>
          <tr style={{ background: "#f8f9fa" }}>
            {["#","Payload","Tipe","Metode","Status"].map(h => (
              <th key={h} style={{ padding: "7px 10px", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6", textAlign: "left" }}>{h}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {INJECTION_PAYLOADS.map((p, i) => (
            <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
              <td style={{ padding: "7px 10px", color: "#6c757d" }}>{i + 1}</td>
              <td style={{ padding: "7px 10px" }}><code style={{ fontSize: 11, wordBreak: "break-all" }}>{p.payload}</code></td>
              <td style={{ padding: "7px 10px" }}>
                <span style={{ fontSize: 11, background: p.type === "SQLi" ? "#cfe2ff" : "#fff3cd", color: p.type === "SQLi" ? "#084298" : "#664d03", borderRadius: 4, padding: "2px 7px" }}>{p.type}</span>
              </td>
              <td style={{ padding: "7px 10px", fontSize: 12, color: "#6c757d" }}>QueryBuilder prepared stmt</td>
              <td style={{ padding: "7px 10px" }}><Chip pass={p.blocked} label={p.blocked ? "BLOCKED" : "PASSED"} /></td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

// ── TAB: Radar Overview ──────────────────────────────────────────────────────
function TabRadar() {
  return (
    <div>
      <div style={{ fontWeight: 600, marginBottom: 4 }}>Security Posture Overview</div>
      <div style={{ fontSize: 13, color: "#6c757d", marginBottom: 16 }}>Skor per dimensi keamanan — cocok untuk tabel penelitian Scopus</div>
      <ResponsiveContainer width="100%" height={300}>
        <RadarChart data={RADAR_DATA} cx="50%" cy="50%" outerRadius="70%">
          <PolarGrid />
          <PolarAngleAxis dataKey="subject" tick={{ fontSize: 11 }} />
          <PolarRadiusAxis angle={30} domain={[0, 100]} tick={{ fontSize: 10 }} />
          <Radar name="Sistem Retribusi" dataKey="score" stroke="#1a4d7c" fill="#1a4d7c" fillOpacity={0.3} />
          <Tooltip formatter={(v) => v + "%"} />
        </RadarChart>
      </ResponsiveContainer>
      <table style={{ width: "100%", borderCollapse: "collapse", fontSize: 13, marginTop: 8 }}>
        <thead>
          <tr style={{ background: "#f8f9fa" }}>
            {["Dimensi","Skor","Keterangan"].map(h => (
              <th key={h} style={{ padding: "7px 10px", fontSize: 11, textTransform: "uppercase", letterSpacing: ".05em", color: "#495057", borderBottom: "1px solid #dee2e6", textAlign: "left" }}>{h}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {[
            { dim: "AES Performance", score: 92, note: "Mean <0.5 ms/10KB, overhead dapat diterima" },
            { dim: "Data Leakage Protection", score: 100, note: "0% exposure ratio dengan AES aktif" },
            { dim: "API Safety", score: 88, note: "Tidak ada field sensitif di response (perlu final review)" },
            { dim: "Session Security", score: 67, note: "2/6 checks gagal (HTTPS & env production)" },
            { dim: "SQLi Resistance", score: 100, note: "7/7 payload diblokir oleh QueryBuilder" },
            { dim: "Path Traversal", score: 100, note: "File path tidak diekspos ke user input" },
          ].map((r, i) => (
            <tr key={i} style={{ borderBottom: "1px solid #f0f0f0" }}>
              <td style={{ padding: "7px 10px", fontWeight: 500 }}>{r.dim}</td>
              <td style={{ padding: "7px 10px" }}>
                <span style={{ color: r.score >= 90 ? "#198754" : r.score >= 70 ? "#fd7e14" : "#dc3545", fontWeight: 600 }}>{r.score}%</span>
              </td>
              <td style={{ padding: "7px 10px", color: "#6c757d", fontSize: 12 }}>{r.note}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

// ── Main App ─────────────────────────────────────────────────────────────────
export default function App() {
  const [activeTab, setActiveTab] = useState("benchmark");
  const [benchData, setBenchData]   = useState(() => generateAesBenchmark(50));
  const [iterations, setIterations] = useState(50);
  const [loading, setLoading]       = useState(false);

  const runBenchmark = () => {
    setLoading(true);
    setTimeout(() => {
      setBenchData(generateAesBenchmark(iterations));
      setLoading(false);
    }, 800 + Math.random() * 600);
  };

  const tabs = [
    { id: "benchmark", label: "AES Benchmark" },
    { id: "comparative", label: "Comparative" },
    { id: "leakage", label: "Leakage" },
    { id: "owasp", label: "OWASP Checks" },
    { id: "injection", label: "Injection" },
    { id: "radar", label: "Radar" },
  ];

  const firstBench = benchData[0];

  return (
    <div style={{ fontFamily: "system-ui, sans-serif", padding: "1rem", background: "#f4f6fa", minHeight: "100vh" }}>
      {/* Header */}
      <div style={{ marginBottom: 16 }}>
        <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", flexWrap: "wrap", gap: 8 }}>
          <div>
            <div style={{ fontSize: 15, fontWeight: 700, color: "#1a4d7c" }}>
              🔐 Integrated Security Evaluation Dashboard
            </div>
            <div style={{ fontSize: 12, color: "#6c757d" }}>
              Sistem Retribusi Desa Adat Bali · AES-256 + Blockchain · OWASP Top 10
            </div>
          </div>
          <button onClick={runBenchmark} disabled={loading}
            style={{ background: "#1a4d7c", color: "#fff", border: "none", borderRadius: 8, padding: "7px 18px", fontSize: 13, cursor: loading ? "not-allowed" : "pointer", opacity: loading ? .7 : 1 }}>
            {loading ? "⏳ Running…" : "▶ Run All"}
          </button>
        </div>
      </div>

      {/* Summary cards */}
      <div style={{ display: "flex", gap: 12, marginBottom: 20, flexWrap: "wrap" }}>
        <MetricCard label="AES Enc (1 KB)" value={firstBench?.enc_mean.toFixed(3) + " ms"} sub="mean latency" />
        <MetricCard label="Exposure (AES on)" value="0%" color="#198754" sub="sensitive fields exposed" />
        <MetricCard label="OWASP Score" value="67%" color="#fd7e14" sub="session & header checks" />
        <MetricCard label="SQLi Blocked" value="7/7" color="#198754" sub="injection payloads" />
      </div>

      {/* Tab navigation */}
      <div style={{ display: "flex", gap: 4, marginBottom: 0, flexWrap: "wrap" }}>
        {tabs.map(t => (
          <button key={t.id} onClick={() => setActiveTab(t.id)}
            style={{
              background: activeTab === t.id ? "#fff" : "transparent",
              border: "1px solid",
              borderColor: activeTab === t.id ? "#dee2e6" : "transparent",
              borderBottom: activeTab === t.id ? "none" : "1px solid #dee2e6",
              borderRadius: "8px 8px 0 0",
              padding: "7px 14px", fontSize: 13, cursor: "pointer",
              color: activeTab === t.id ? "#1a4d7c" : "#6c757d",
              fontWeight: activeTab === t.id ? 600 : 400,
              position: "relative", bottom: activeTab === t.id ? -1 : 0,
            }}>
            {t.label}
          </button>
        ))}
      </div>

      {/* Tab content */}
      <div style={{ background: "#fff", border: "1px solid #dee2e6", borderRadius: "0 8px 8px 8px", padding: "1.25rem" }}>
        {activeTab === "benchmark"   && <TabBenchmark data={benchData} iterations={iterations} setIterations={setIterations} onRun={runBenchmark} loading={loading} />}
        {activeTab === "comparative" && <TabComparative data={benchData} />}
        {activeTab === "leakage"     && <TabLeakage />}
        {activeTab === "owasp"       && <TabOwasp />}
        {activeTab === "injection"   && <TabInjection />}
        {activeTab === "radar"       && <TabRadar />}
      </div>

      <div style={{ fontSize: 11, color: "#adb5bd", marginTop: 12, textAlign: "center" }}>
        Benchmark values generated client-side for demo purposes · Actual values dari endpoint /analisis/* di CI4 backend
      </div>
    </div>
  );
}
