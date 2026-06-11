import { useState, useRef } from "react";

const COLORS = {
  primary: "#810B38",
  primaryDark: "#421111",
  accent: "#B33968",
  bg: "#EADCC9",
  surface: "#F7EFE5",
  border: "#DCC3AA",
  text: "#3A1F27",
  textMuted: "#8C7670",
  sidebar: "#541A1A",
  success: "#10B981",
  warning: "#F59E0B",
  danger: "#EF4444",
};

const LOKASI_LIST = ["Gedung A","Gedung B","Gedung C","Ruang Kelas","Laboratorium","Perpustakaan","Kantin","Toilet","Aula","Lapangan"];

function getStatusFromJumlah(n) {
  if (!n || n < 1) return null;
  if (n <= 2) return "Ringan";
  if (n <= 5) return "Sedang";
  return "Berat";
}

const BADGE_STYLE = {
  Ringan: { background: "#D1FAE5", color: "#065F46" },
  Sedang: { background: "#FEF3C7", color: "#92400E" },
  Berat:  { background: "#FEE2E2", color: "#991B1B" },
};

const INITIAL_LAPORANS = [
  { id: 1, lokasi_fasilitas: "Gedung A", waktu_laporan: "2025-06-01T08:30", jumlah_fasilitas_rusak: 2, status_kerusakan: "Ringan", deskripsi: "Beberapa lampu di koridor padam", foto_bukti: null },
  { id: 2, lokasi_fasilitas: "Laboratorium", waktu_laporan: "2025-06-03T14:00", jumlah_fasilitas_rusak: 4, status_kerusakan: "Sedang", deskripsi: "Kursi rusak dan meja goyang di Lab Komputer", foto_bukti: null },
  { id: 3, lokasi_fasilitas: "Toilet", waktu_laporan: "2025-06-05T10:15", jumlah_fasilitas_rusak: 7, status_kerusakan: "Berat", deskripsi: "Keran bocor dan pintu tidak bisa dikunci", foto_bukti: null },
];

const S = {
  btn: (variant="primary", size="md") => ({
    display:"inline-flex", alignItems:"center", gap:6,
    padding: size==="sm" ? "5px 12px" : "9px 18px",
    borderRadius:8, fontSize: size==="sm" ? 12 : 14, fontWeight:600,
    border:"none", cursor:"pointer", textDecoration:"none", transition:"all .18s",
    ...(variant==="primary" && { background:COLORS.primary, color:"#fff" }),
    ...(variant==="warning" && { background:COLORS.warning, color:"#fff" }),
    ...(variant==="danger"  && { background:COLORS.danger,  color:"#fff" }),
    ...(variant==="success" && { background:COLORS.success, color:"#fff" }),
    ...(variant==="outline" && { background:"transparent", border:`1.5px solid ${COLORS.border}`, color:COLORS.text }),
  }),
  input: (invalid=false) => ({
    width:"100%", padding:"10px 14px", border:`1.5px solid ${invalid ? COLORS.danger : COLORS.border}`,
    borderRadius:8, fontSize:14, fontFamily:"Inter, sans-serif", color:COLORS.text,
    background:COLORS.surface, outline:"none", boxSizing:"border-box",
  }),
  label: { display:"block", fontSize:13, fontWeight:600, marginBottom:6, color:COLORS.text },
  formGroup: { marginBottom:18 },
  card: { background:COLORS.surface, borderRadius:12, boxShadow:"0 2px 8px rgba(84,26,26,.05)", border:`1px solid ${COLORS.border}` },
  cardHeader: { padding:"18px 22px", borderBottom:`1px solid ${COLORS.border}`, display:"flex", alignItems:"center", justifyContent:"space-between" },
  cardTitle: { fontFamily:"'Plus Jakarta Sans',sans-serif", fontWeight:700, fontSize:16 },
};

function AuthWrapper({ children }) {
  return (
    <div style={{
      minHeight: "100vh",
      display: "flex",
      alignItems: "center",
      justifyContent: "center",
      background: `linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)), url('/images/kampus.jpg') center/cover no-repeat`,
      padding: 20,
    }}>
      {children}
    </div>
  );
}

function AuthLogo({ title, subtitle }) {
  return (
    <div style={{ textAlign: "center", marginBottom: 28 }}>
      <div
        style={{
          marginBottom: 12,
        }}
      >
        <img
          src="/images/telkom.png"
          alt="Logo SmartCampus"
          style={{
            width: "90px",
            height: "90px",
            objectFit: "contain",
          }}
        />
      </div>

      <h1
        style={{
          fontFamily: "'Plus Jakarta Sans', sans-serif",
          fontSize: 20,
          fontWeight: 700,
          color: COLORS.primary,
          margin: 0,
        }}
      >
        {title}
      </h1>

      <p
        style={{
          color: COLORS.textMuted,
          fontSize: 13,
          margin: "4px 0 0",
        }}
      >
        {subtitle}
      </p>
    </div>
  );
}

function LoginPage({ onLogin, onGoRegister }) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");

  function handleSubmit(e) {
    e.preventDefault();
    if (!email) { setError("Email wajib diisi"); return; }
    if (!password) { setError("Password wajib diisi"); return; }
    onLogin({ nama: email.split("@")[0] || "User" });
  }

  return (
    <AuthWrapper>
      <div style={{ background:COLORS.surface, borderRadius:20, padding:40, width:"100%", maxWidth:420, boxShadow:"0 4px 20px rgba(84,26,26,.08)" }}>
        <AuthLogo title="SmartCampus" subtitle="Facility Report System" />
        {error && <div style={{ padding:"12px 16px", borderRadius:8, fontSize:14, marginBottom:18, background:"#FEE2E2", color:"#991B1B", borderLeft:`4px solid ${COLORS.danger}` }}>{error}</div>}
        <form onSubmit={handleSubmit} noValidate>
          <div style={S.formGroup}>
            <label style={S.label}>Email</label>
            <input style={S.input()} type="email" placeholder="operator@kampus.ac.id" value={email} onChange={e=>setEmail(e.target.value)} />
          </div>
          <div style={S.formGroup}>
            <label style={S.label}>Password</label>
            <input style={S.input()} type="password" placeholder="••••••••" value={password} onChange={e=>setPassword(e.target.value)} />
          </div>
          <button type="submit" style={{ ...S.btn("primary"), width:"100%", justifyContent:"center" }}>Masuk</button>
        </form>
        <p style={{ textAlign:"center", marginTop:18, fontSize:13, color:COLORS.textMuted }}>
          Belum punya akun?{" "}
          <span onClick={onGoRegister} style={{ color:COLORS.primary, fontWeight:600, cursor:"pointer" }}>Daftar sekarang</span>
        </p>
      </div>
    </AuthWrapper>
  );
}

function RegisterPage({ onRegister, onGoLogin }) {
  const [form, setForm] = useState({ nama:"", email:"", password:"", confirm:"" });
  const [errors, setErrors] = useState({});

  function handleSubmit(e) {
    e.preventDefault();
    const errs = {};
    if (!form.nama) errs.nama = "Nama wajib diisi";
    if (!form.email) errs.email = "Email wajib diisi";
    if (!form.password) errs.password = "Password wajib diisi";
    else if (form.password.length < 6) errs.password = "Minimal 6 karakter";
    if (form.password !== form.confirm) errs.confirm = "Password tidak cocok";
    if (Object.keys(errs).length) { setErrors(errs); return; }
    onRegister({ nama: form.nama });
  }

  return (
    <AuthWrapper>
      <div style={{ background:COLORS.surface, borderRadius:20, padding:40, width:"100%", maxWidth:460, boxShadow:"0 4px 20px rgba(84,26,26,.08)" }}>
        <AuthLogo title="Buat Akun" subtitle="SmartCampus Facility Report" />
        <form onSubmit={handleSubmit} noValidate>
          <div style={S.formGroup}>
            <label style={S.label}>Nama Lengkap</label>
            <input style={S.input(!!errors.nama)} placeholder="Nama lengkap Anda" value={form.nama} onChange={e=>setForm({...form,nama:e.target.value})} />
            {errors.nama && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.nama}</span>}
          </div>
          <div style={S.formGroup}>
            <label style={S.label}>Email</label>
            <input style={S.input(!!errors.email)} type="email" placeholder="email@kampus.ac.id" value={form.email} onChange={e=>setForm({...form,email:e.target.value})} />
            {errors.email && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.email}</span>}
          </div>
          <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr", gap:16 }}>
            <div style={S.formGroup}>
              <label style={S.label}>Password</label>
              <input style={S.input(!!errors.password)} type="password" placeholder="Min. 6 karakter" value={form.password} onChange={e=>setForm({...form,password:e.target.value})} />
              {errors.password && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.password}</span>}
            </div>
            <div style={S.formGroup}>
              <label style={S.label}>Konfirmasi Password</label>
              <input style={S.input(!!errors.confirm)} type="password" placeholder="Ulangi password" value={form.confirm} onChange={e=>setForm({...form,confirm:e.target.value})} />
              {errors.confirm && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.confirm}</span>}
            </div>
          </div>
          <button type="submit" style={{ ...S.btn("primary"), width:"100%", justifyContent:"center" }}>Daftar</button>
        </form>
        <p style={{ textAlign:"center", marginTop:18, fontSize:13, color:COLORS.textMuted }}>
          Sudah punya akun?{" "}
          <span onClick={onGoLogin} style={{ color:COLORS.primary, fontWeight:600, cursor:"pointer" }}>Masuk</span>
        </p>
      </div>
    </AuthWrapper>
  );
}


function Sidebar({ activePage, onNavigate, user, onLogout, isOpen, onClose }) {
  const initials = user.nama ? user.nama[0].toUpperCase() : "U";
  const navItems = [
    { key:"dashboard", label:"Dashboard" },
    { key:"laporan",   label:"Data Laporan"},
    { key:"tambah",    label:"Tambah Laporan"},
  ];
  return (
    <>
      {isOpen && <div onClick={onClose} style={{ position:"fixed", inset:0, background:"rgba(0,0,0,.4)", zIndex:99 }} />}
      <aside style={{
        width:240, background:COLORS.sidebar, display:"flex", flexDirection:"column",
        position:"fixed", top:0, left:0, bottom:0, zIndex:100,
        transform: isOpen ? "translateX(0)" : undefined,
        transition:"transform .3s",
      }}>
        <div style={{ padding:"20px 18px", borderBottom:"1px solid rgba(220,195,170,.2)" }}>
          <div style={{ display:"flex", alignItems:"center", gap:10 }}>
           <img src="/images/telkom.png" alt="Logo Telkom" style={{
            width: "40px",
            height: "40px",
            objectFit: "contain"
  }}
/>
            <div>
              <div style={{ fontFamily:"'Plus Jakarta Sans',sans-serif", fontWeight:700, fontSize:15, color:"#F1E2D1", lineHeight:1.2 }}>SmartCampus</div>
              <div style={{ fontSize:11, color:"#DCC3AA" }}>Facility Report</div>
            </div>
          </div>
        </div>
        <nav style={{ flex:1, padding:"16px 10px", overflowY:"auto" }}>
          <div style={{ fontSize:11, fontWeight:600, textTransform:"uppercase", letterSpacing:".08em", color:"#DCC3AA", padding:"8px 8px 4px" }}>Menu</div>
          {navItems.map(item => (
            <div key={item.key}
              onClick={() => { onNavigate(item.key); onClose(); }}
              style={{
                display:"flex", alignItems:"center", gap:10, padding:"10px 12px", borderRadius:8,
                fontSize:14, fontWeight: activePage===item.key ? 600 : 500,
                color: activePage===item.key ? "#fff" : "#EADCC9",
                background: activePage===item.key ? COLORS.primary : "transparent",
                cursor:"pointer", marginBottom:2, transition:"all .18s",
              }}
            >
              <span style={{ fontSize:17, width:20, textAlign:"center" }}>{item.icon}</span>
              {item.label}
            </div>
          ))}
        </nav>
        <div style={{ padding:"14px 10px", borderTop:"1px solid rgba(220,195,170,.2)" }}>
          <div style={{ display:"flex", alignItems:"center", gap:10, padding:"10px 12px", borderRadius:8, marginBottom:4 }}>
            <div style={{
              width:34, height:34,
              background:`linear-gradient(135deg, ${COLORS.primary}, ${COLORS.accent})`,
              borderRadius:"50%", display:"flex", alignItems:"center", justifyContent:"center",
              color:"#fff", fontSize:14, fontWeight:700, flexShrink:0,
            }}>{initials}</div>
            <div>
              <div style={{ fontWeight:600, fontSize:13, color:"#F1E2D1" }}>{user.nama}</div>
              <div style={{ fontSize:11, color:"#DCC3AA" }}>Operator</div>
            </div>
          </div>
          <div onClick={onLogout} style={{
            display:"flex", alignItems:"center", gap:10, padding:"10px 12px", borderRadius:8,
            fontSize:14, fontWeight:500, color:COLORS.danger, cursor:"pointer",
          }}>
            <span style={{ fontSize:17, width:20, textAlign:"center" }}>🚪</span> Logout
          </div>
        </div>
      </aside>
    </>
  );
}

function Topbar({ title, subtitle, onToggleSidebar }) {
  return (
    <div style={{
      background:COLORS.surface, borderBottom:`1px solid ${COLORS.border}`,
      padding:"14px 28px", display:"flex", alignItems:"center", justifyContent:"space-between",
      position:"sticky", top:0, zIndex:50,
    }}>
      <div style={{ display:"flex", alignItems:"center", gap:12 }}>
        <button onClick={onToggleSidebar} style={{ background:"none", border:"none", fontSize:22, cursor:"pointer", color:COLORS.sidebar, display:"none" }} id="hamburger">☰</button>
        <div>
          <div style={{ fontFamily:"'Plus Jakarta Sans',sans-serif", fontWeight:700, fontSize:18 }}>{title}</div>
          <div style={{ fontSize:12, color:COLORS.textMuted }}>{subtitle}</div>
        </div>
      </div>
    </div>
  );
}

function MainLayout({ activePage, title, subtitle, user, onNavigate, onLogout, children }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  return (
    <div style={{ display:"flex", minHeight:"100vh", fontFamily:"Inter, sans-serif" }}>
      <Sidebar activePage={activePage} onNavigate={onNavigate} user={user} onLogout={onLogout}
               isOpen={sidebarOpen} onClose={()=>setSidebarOpen(false)} />
      <div style={{ marginLeft:240, flex:1, minWidth:0 }}>
        <Topbar title={title} subtitle={subtitle} onToggleSidebar={()=>setSidebarOpen(s=>!s)} />
        <div style={{
          background: `linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)), url('/images/kampus.jpg') center/cover no-repeat`,
          minHeight:"calc(100vh - 65px)", padding:"24px 28px 28px",
          minHeight: "100vh",
  
        }}>
          {children}
        </div>
      </div>
    </div>
  );
}

function Dashboard({ user, laporans, onNavigate }) {
  const total  = laporans.length;
  const ringan = laporans.filter(l=>l.status_kerusakan==="Ringan").length;
  const sedang = laporans.filter(l=>l.status_kerusakan==="Sedang").length;
  const berat  = laporans.filter(l=>l.status_kerusakan==="Berat").length;
  const recent = laporans.slice(-5).reverse();

  const stats = [
    { label:"Total Laporan", value:total,iconBg:"#FEE2E2", iconColor:"#991B1B" },
    { label:"Status Ringan",  value:ringan, iconBg:"#D1FAE5", iconColor:"#065F46" },
    { label:"Status Sedang",  value:sedang, iconBg:"#FEF3C7", iconColor:"#92400E" },
    { label:"Status Berat",   value:berat, iconBg:"#FEE2E2", iconColor:"#991B1B" },
  ];

  return (
    <>
      <div style={{ display:"grid", gridTemplateColumns:"repeat(auto-fit, minmax(180px, 1fr))", gap:16, marginBottom:24 }}>
        {stats.map((s,i) => (
          <div key={i} style={{ ...S.card, padding:20, display:"flex", alignItems:"center", gap:14 }}>
            <div style={{ width:48, height:48, borderRadius:12, background:s.iconBg, display:"flex", alignItems:"center", justifyContent:"center", fontSize:22, flexShrink:0 }}>{s.icon}</div>
            <div>
              <div style={{ fontFamily:"'Plus Jakarta Sans',sans-serif", fontSize:26, fontWeight:700, lineHeight:1 }}>{s.value}</div>
              <div style={{ fontSize:12, color:COLORS.textMuted, marginTop:2 }}>{s.label}</div>
            </div>
          </div>
        ))}
      </div>
      <div style={S.card}>
        <div style={S.cardHeader}>
          <span style={S.cardTitle}>Laporan Terbaru</span>
          <button style={S.btn("outline","sm")} onClick={()=>onNavigate("laporan")}>Lihat Semua</button>
        </div>
        <div style={{ padding:0 }}>
          {recent.length === 0 ? (
            <div style={{ textAlign:"center", padding:"50px 20px", color:COLORS.textMuted }}>
              <div style={{ fontSize:48, marginBottom:12 }}>📭</div>
              <p style={{ fontSize:14, marginBottom:16 }}>Belum ada laporan. Mulai dengan menambahkan laporan baru.</p>
              <button style={S.btn("primary")} onClick={()=>onNavigate("tambah")}>Tambah Laporan</button>
            </div>
          ) : (
            <div style={{ overflowX:"auto" }}>
              <table style={{ width:"100%", borderCollapse:"collapse", fontSize:14 }}>
                <thead>
                  <tr>{["Lokasi","Waktu","Jumlah","Status","Deskripsi"].map(h=>(
                    <th key={h} style={{ background:COLORS.bg, padding:"11px 14px", textAlign:"left", fontWeight:600, fontSize:12, textTransform:"uppercase", letterSpacing:".05em", color:COLORS.textMuted, borderBottom:`1px solid ${COLORS.border}` }}>{h}</th>
                  ))}</tr>
                </thead>
                <tbody>
                  {recent.map(l=>(
                    <tr key={l.id}>
                      <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{l.lokasi_fasilitas}</td>
                      <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{new Date(l.waktu_laporan).toLocaleString("id-ID",{day:"2-digit",month:"2-digit",year:"numeric",hour:"2-digit",minute:"2-digit"})}</td>
                      <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{l.jumlah_fasilitas_rusak} unit</td>
                      <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>
                        <span style={{ display:"inline-flex", alignItems:"center", padding:"3px 10px", borderRadius:99, fontSize:11, fontWeight:600, ...BADGE_STYLE[l.status_kerusakan] }}>{l.status_kerusakan}</span>
                      </td>
                      <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle", maxWidth:200, overflow:"hidden", textOverflow:"ellipsis", whiteSpace:"nowrap" }}>{l.deskripsi}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </div>
      </div>
    </>
  );
}

function LaporanIndex({ laporans, onNavigate, onDelete, onEdit }) {
  return (
    <div style={S.card}>
      <div style={S.cardHeader}>
        <span style={S.cardTitle}>Daftar Laporan Saya</span>
        <button style={S.btn("primary","sm")} onClick={()=>onNavigate("tambah")}>Tambah Laporan</button>
      </div>
      <div style={{ padding:0 }}>
        {laporans.length === 0 ? (
          <div style={{ textAlign:"center", padding:"50px 20px", color:COLORS.textMuted }}>
            <div style={{ fontSize:48, marginBottom:12 }}></div>
            <p style={{ fontSize:14, marginBottom:16 }}>Belum ada laporan yang tercatat. Tambahkan laporan pertama Anda.</p>
            <button style={S.btn("primary")} onClick={()=>onNavigate("tambah")}>Tambah Laporan</button>
          </div>
        ) : (
          <div style={{ overflowX:"auto" }}>
            <table style={{ width:"100%", borderCollapse:"collapse", fontSize:14 }}>
              <thead>
                <tr>{["#","Lokasi Fasilitas","Waktu Laporan","Jumlah Rusak","Status","Deskripsi","Foto Bukti","Aksi"].map(h=>(
                  <th key={h} style={{ background:COLORS.bg, padding:"11px 14px", textAlign:"left", fontWeight:600, fontSize:12, textTransform:"uppercase", letterSpacing:".05em", color:COLORS.textMuted, borderBottom:`1px solid ${COLORS.border}` }}>{h}</th>
                ))}</tr>
              </thead>
              <tbody>
                {laporans.map((l,i)=>(
                  <tr key={l.id}>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{i+1}</td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{l.lokasi_fasilitas}</td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{new Date(l.waktu_laporan).toLocaleString("id-ID",{day:"2-digit",month:"2-digit",year:"numeric",hour:"2-digit",minute:"2-digit"})}</td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>{l.jumlah_fasilitas_rusak} unit</td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>
                      <span style={{ display:"inline-flex", alignItems:"center", padding:"3px 10px", borderRadius:99, fontSize:11, fontWeight:600, ...BADGE_STYLE[l.status_kerusakan] }}>{l.status_kerusakan}</span>
                    </td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle", maxWidth:180, overflow:"hidden", textOverflow:"ellipsis", whiteSpace:"nowrap" }} title={l.deskripsi}>{l.deskripsi}</td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>
                      {l.foto_bukti ? (
                        <img src={l.foto_bukti} alt="foto" style={{ width:44, height:44, objectFit:"cover", borderRadius:6, border:`1px solid ${COLORS.border}` }} />
                      ) : "—"}
                    </td>
                    <td style={{ padding:"12px 14px", borderBottom:`1px solid ${COLORS.border}`, verticalAlign:"middle" }}>
                      <div style={{ display:"flex", gap:6 }}>
                        <button style={S.btn("warning","sm")} onClick={()=>onEdit(l.id)}>Edit</button>
                        <button style={S.btn("danger","sm")} onClick={()=>{ if(window.confirm("Yakin ingin menghapus laporan ini?")) onDelete(l.id); }}>Hapus</button>
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}

function LaporanForm({ initial, onSave, onCancel, isEdit }) {
  const now = new Date();
  const localNow = new Date(now.getTime() - now.getTimezoneOffset()*60000).toISOString().slice(0,16);

  const [form, setForm] = useState({
    lokasi_fasilitas: initial?.lokasi_fasilitas || "",
    waktu_laporan: initial?.waktu_laporan || localNow,
    jumlah_fasilitas_rusak: initial?.jumlah_fasilitas_rusak || "",
    deskripsi: initial?.deskripsi || "",
    foto_bukti: initial?.foto_bukti || null,
  });
  const [errors, setErrors] = useState({});
  const [preview, setPreview] = useState(initial?.foto_bukti || null);
  const fileRef = useRef();

  const statusHint = getStatusFromJumlah(Number(form.jumlah_fasilitas_rusak));

  function handleFile(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
      setPreview(ev.target.result);
      setForm(f => ({...f, foto_bukti: ev.target.result}));
    };
    reader.readAsDataURL(file);
  }

  function handleSubmit(e) {
    e.preventDefault();
    const errs = {};
    if (!form.lokasi_fasilitas) errs.lokasi = "Lokasi wajib dipilih";
    if (!form.waktu_laporan)   errs.waktu = "Waktu wajib diisi";
    if (!form.jumlah_fasilitas_rusak || form.jumlah_fasilitas_rusak < 1) errs.jumlah = "Jumlah minimal 1";
    if (!form.deskripsi)       errs.deskripsi = "Deskripsi wajib diisi";
    if (Object.keys(errs).length) { setErrors(errs); return; }
    const jumlah = Number(form.jumlah_fasilitas_rusak);
    onSave({
      ...form,
      jumlah_fasilitas_rusak: jumlah,
      status_kerusakan: getStatusFromJumlah(jumlah),
    });
  }

  return (
    <div style={{ maxWidth:700, margin:"0 auto", paddingTop: isEdit ? 80 : 40 }}>
      <div style={S.card}>
        <div style={S.cardHeader}>
          <span style={S.cardTitle}>{isEdit ? `Edit Laporan #${initial?.id}` : "Form Laporan Kerusakan"}</span>
          <button style={S.btn("outline","sm")} onClick={onCancel}>← Kembali</button>
        </div>
        <div style={{ padding:22 }}>
          <form onSubmit={handleSubmit} noValidate>
            <div style={{ display:"grid", gridTemplateColumns:"1fr 1fr", gap:16 }}>
              <div style={S.formGroup}>
                <label style={S.label}>Lokasi Fasilitas</label>
                <select style={S.input(!!errors.lokasi)} value={form.lokasi_fasilitas} onChange={e=>setForm({...form,lokasi_fasilitas:e.target.value})}>
                  <option value="">-- Pilih Lokasi --</option>
                  {LOKASI_LIST.map(l=><option key={l} value={l}>{l}</option>)}
                </select>
                {errors.lokasi && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.lokasi}</span>}
              </div>
              <div style={S.formGroup}>
                <label style={S.label}>Waktu Laporan</label>
                <input style={S.input(!!errors.waktu)} type="datetime-local" value={form.waktu_laporan} onChange={e=>setForm({...form,waktu_laporan:e.target.value})} />
                {errors.waktu && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.waktu}</span>}
              </div>
            </div>

            <div style={S.formGroup}>
              <label style={S.label}>Jumlah Fasilitas Rusak</label>
              <input style={S.input(!!errors.jumlah)} type="number" min="1" placeholder="Masukkan jumlah"
                     value={form.jumlah_fasilitas_rusak} onChange={e=>setForm({...form,jumlah_fasilitas_rusak:e.target.value})} />
              {statusHint && <span style={{ fontSize:12, color:COLORS.primary, fontWeight:600, display:"block", marginTop:4 }}>→ Status: {statusHint}</span>}
              <span style={{ fontSize:12, color:COLORS.textMuted, display:"block", marginTop:2 }}>1–2 = Ringan | 3–5 = Sedang | &gt;5 = Berat</span>
              {errors.jumlah && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.jumlah}</span>}
            </div>

            <div style={S.formGroup}>
              <label style={S.label}>Deskripsi Kerusakan</label>
              <textarea style={{ ...S.input(!!errors.deskripsi), minHeight:90, resize:"vertical" }}
                        placeholder="Jelaskan kondisi kerusakan secara singkat dan jelas..."
                        value={form.deskripsi} onChange={e=>setForm({...form,deskripsi:e.target.value})} />
              {errors.deskripsi && <span style={{ fontSize:12, color:COLORS.danger }}>{errors.deskripsi}</span>}
            </div>

            <div style={S.formGroup}>
              <label style={S.label}>Foto Bukti Kerusakan</label>
              {isEdit && initial?.foto_bukti && (
                <div style={{ marginBottom:10, display:"flex", alignItems:"center", gap:10, padding:10, background:COLORS.bg, borderRadius:8, border:`1px solid ${COLORS.border}` }}>
                  <img src={initial.foto_bukti} style={{ width:60, height:60, objectFit:"cover", borderRadius:6 }} alt="foto saat ini" />
                  <div>
                    <div style={{ fontSize:12, fontWeight:600 }}>Foto saat ini</div>
                    <div style={{ fontSize:11, color:COLORS.textMuted }}>Upload baru untuk mengganti</div>
                  </div>
                </div>
              )}
              <div onClick={()=>fileRef.current?.click()} style={{
                border:`2px dashed ${COLORS.border}`, borderRadius:10, padding:24, textAlign:"center",
                cursor:"pointer", background:COLORS.bg, transition:"all .2s",
              }}>
                <div style={{ fontSize:32, marginBottom:8 }}></div>
                <div style={{ fontSize:13, color:COLORS.textMuted }}>
                  Klik untuk upload foto atau <strong style={{ color:COLORS.primary }}>drag & drop</strong>
                </div>
                <div style={{ fontSize:12, color:COLORS.textMuted, marginTop:4 }}>Format: JPG, JPEG, PNG — Maks. 5MB</div>
                {preview && <img src={preview} alt="preview" style={{ maxWidth:"100%", maxHeight:180, borderRadius:8, marginTop:10 }} />}
              </div>
              <input ref={fileRef} type="file" accept=".jpg,.jpeg,.png" style={{ display:"none" }} onChange={handleFile} />
            </div>

            <div style={{ display:"flex", gap:10, justifyContent:"flex-end" }}>
              <button type="button" style={S.btn("outline")} onClick={onCancel}>Batal</button>
              <button type="submit" style={S.btn(isEdit ? "warning" : "primary")}>
                {isEdit ? "Perbarui Laporan" : "Simpan Laporan"}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}

export default function App() {
  const [authPage, setAuthPage] = useState("login"); 
  const [user, setUser]         = useState(null);
  const [page, setPage]         = useState("dashboard");
  const [laporans, setLaporans] = useState(INITIAL_LAPORANS);
  const [editId, setEditId]     = useState(null);
  const [flash, setFlash]       = useState("");

  function showFlash(msg) {
    setFlash(msg);
    setTimeout(()=>setFlash(""), 3000);
  }

  if (!user) {
    if (authPage === "login") return <LoginPage onLogin={u=>setUser(u)} onGoRegister={()=>setAuthPage("register")} />;
    return <RegisterPage onRegister={u=>{ setUser(u); setAuthPage("login"); }} onGoLogin={()=>setAuthPage("login")} />;
  }

  function navigate(p) {
    setPage(p);
    setEditId(null);
  }

  function handleDelete(id) {
    setLaporans(ls => ls.filter(l=>l.id!==id));
    showFlash("Laporan berhasil dihapus.");
  }

  function handleSave(data) {
    if (editId) {
      setLaporans(ls => ls.map(l => l.id===editId ? {...l,...data} : l));
      showFlash("Laporan berhasil diperbarui.");
    } else {
      const newId = Math.max(0, ...laporans.map(l=>l.id)) + 1;
      setLaporans(ls => [...ls, { id: newId, ...data }]);
      showFlash("Laporan berhasil disimpan.");
    }
    navigate("laporan");
  }

  const PAGE_META = {
    dashboard: { title:"Dashboard", subtitle:`Selamat datang, ${user.nama}` },
    laporan:   { title:"Data Laporan", subtitle:"Daftar laporan kerusakan fasilitas kampus" },
    tambah:    { title:"Tambah Laporan", subtitle:"Catat kerusakan fasilitas kampus baru" },
    edit:      { title:"Edit Laporan", subtitle:"Perbarui data laporan kerusakan" },
  };

  const meta = PAGE_META[page] || PAGE_META.dashboard;

  return (
    <MainLayout activePage={page} title={meta.title} subtitle={meta.subtitle} user={user}
                onNavigate={navigate} onLogout={()=>setUser(null)}>
      {flash && (
        <div style={{ padding:"12px 16px", borderRadius:8, fontSize:14, marginBottom:18, background:"#D1FAE5", color:"#065F46", borderLeft:"4px solid #10B981" }}>
          {flash}
        </div>
      )}
      {page==="dashboard" && <Dashboard user={user} laporans={laporans} onNavigate={navigate} />}
      {page==="laporan"   && <LaporanIndex laporans={laporans} onNavigate={navigate} onDelete={handleDelete} onEdit={id=>{ setEditId(id); setPage("edit"); }} />}
      {page==="tambah"    && <LaporanForm isEdit={false} onSave={handleSave} onCancel={()=>navigate("laporan")} />}
      {page==="edit"      && <LaporanForm isEdit initial={laporans.find(l=>l.id===editId)} onSave={handleSave} onCancel={()=>navigate("laporan")} />}
    </MainLayout>
  );
}
