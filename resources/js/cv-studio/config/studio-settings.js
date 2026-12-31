const studio = window.cvStudio;
const FIXED = { fullName: studio.fullName || "Alex Martin" };
const THEMES = {
  pdf:{accent:"#1d5c63"}, modern:{accent:"#2563eb"}, sidebar:{accent:"#a8763c"},
  bold:{accent:"#be123c"}, classic:{accent:"#111111"}, minimal:{accent:"#111111"},
  ats:{accent:"#1f2937"}, editorial:{accent:"#7a2e2e"}, compact:{accent:"#0f4c81"}
};
const FONTS = {Inter:"'Inter',sans-serif",Lato:"'Lato',sans-serif",Poppins:"'Poppins',sans-serif","Source Sans":"'Source Sans 3',sans-serif",Merriweather:"'Merriweather',serif",Playfair:"'Playfair Display',serif",Arial:"Arial,Helvetica,sans-serif",Georgia:"Georgia,'Times New Roman',serif"};
const PALETTES = [
  {a:"#1d5c63",b:"#14202b"},{a:"#2563eb",b:"#14202b"},
  {a:"#2f6f4e",b:"#1f2e26"},{a:"#be123c",b:"#2a1218"},
  {a:"#7c3aed",b:"#1e1b3a"},{a:"#a8763c",b:"#1f2e26"},{a:"#111111",b:"#111111"},
  {a:"#1e3a8a",b:"#0f1a3a"},{a:"#0f766e",b:"#10302e"},{a:"#059669",b:"#0b2e22"},{a:"#475569",b:"#1e293b"},
  {a:"#c2410c",b:"#2b1608"},{a:"#be185d",b:"#2a0f1d"},{a:"#86198f",b:"#2a0f2e"},{a:"#9a3412",b:"#2b1a12"},{a:"#0284c7",b:"#0c2a3d"}
];
const TEXT_PRESETS = [
  {i:"#1b2430",t:"#4a5563"},{i:"#000000",t:"#222222"},{i:"#2b2b2b",t:"#555555"}
];
const SECTION_KEYS = ["contact","stats","profil","experience","tags","projets","competences","formation","certifs","langues","softskills","loisirs","infos","liens"];
const DEFAULT_ORDER = ["profil","experience","projets","competences","formation","certifs","langues","softskills","loisirs","infos"];
const HEADER_KEYS = ["role","availability","avatar"];
const STYLE_DEF = {ink:"#1b2430",text:"#4a5563",band:"#14202b",bandText:"#ffffff",bg:"#ffffff",link:"#1a56db",font:"Inter",size:12,space:1,margin:15};
const THEME_STYLE = {sidebar:{band:"#1f2e26",bg:"#f7f3ec"},ats:{font:"Arial",ink:"#111111",text:"#333333"},editorial:{font:"Georgia",ink:"#1a1a1a",text:"#3d3d3d"},compact:{size:11.5,space:.85,margin:13}};
const MIN_BODY_PX = 9;
const BASE_CONTACT = ["location","phone","email"];
const LANGS = ["fr","en","it"];


