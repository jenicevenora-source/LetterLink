<?php
session_start();
header('Content-Type: text/html; charset=utf-8');


$WORD_LIST = [
    "ABADI","ACARA","ADUAN","AGAMA","AGUNG","AJANG","AKRAB","AKSES","ALIBI","ALTAR","AMBIL","AMATI","AMPUH","ANEKA","ANGKA","ANGIN","ANGSA","ANJUR","ANTAR","ANTIK","ANTRE","AORTA","APUNG","APRIL","AROMA","ARSIP","ARTIS","ARWAH","ARUNG","ASPEK","ASPAL","ASING","ASTRO","ATLET","ATLAS","AWALI","AJUAN","AURAT","ASYIK","AUDIO","ALIAS"
, "BABAT","BADAI","BADAN","BAGUS","BAKAR","BAKTI","BALAP","BALAS","BALOK","BALON","BALUT","BAMBU","BANIR","BAPAK","BARAT","BARIS","BASAH","BASMI","BATAS","BATIN","BATOK","BATUK","BAWAH","BAYAM","BAYAR","BEBAN","BEBEK","BEKAL","BEKAS","BELAH","BELAI","BELIT","BELOK","BENAR","BENIH","BERAS","BERAT","BESOK","BETAH","BETIS","BETUL","BIBIR","BIDAN","BIJAK","BIKIN","BILAH","BILAS","BILIK","BINAR","BIRIT","BISIK","BISUL","BODOH","BOBOT","BONUS","BOROS","BURUK","BURUH","BUSUK","BUTUH",
"CABAI","CABUT","CADAR","CAKAP","CALON","CANDA","CAPAI","CATAT","CELAH","CELUP","CEPAT","CERAH","CERAI","CERNA","CETAK","CICAK","CIDUK","CIPTA","CINTA","COCOK","COPOT","CORAK","CUACA","CUBIT","CULIK","CURAH","CURAM",
"DADAR","DALAM","DAMAI","DAMBA","DARAT","DARAH","DASAR","DATAR","DEKAT","DERAS","DESAK","DETIK","DUDUK","DUNIA","DUNGU","DUSTA","DUKUN"
,"EJAAN","ELANG","EMBUN","EMOSI","ENDAP","ENZIM","ETIKA","ETNIS", "EDISI",
"FAKTA","FAJAR","FAKIR","FOKUS","FORUM","FLORA","FINAL","FISIK",
"GADIS","GAGAL","GAJAH","GALAU","GANAS","GARAM","GARIS","GASAK","GEBUK","GEDOR","GELAP","GELAS","GEMAR","GEMPA","GENAP","GERAK","GESER","GETAR","GITAR","GUGAT","GULAI",
"HABIS","HADAP","HADIR","HAFAL","HAJAR","HALUS","HAMIL","HARAP","HARUM","HASIL","HASUT","HEBAT","HEWAN","HIJAU","HUKUM","HUJAN","HUMOR","HUTAN","HALAL", "HARAM",
"IDOLA","IKLAN","IKLIM","IKRAR","IKUTI","IMPAS","INDAH","INDUK","INJIL","INSAN",
"JABAT","JAKET","JALAN","JAMIN","JAMUR","JANDA","JARAK","JASAD","JATUH","JAWAB","JELAS","JENIS","JERUK","JUANG","JUDUL",
"KABAR","KABUT","KADAL","KAGET","KALAH","KAMAR","KAMIS","KANDA","KARIB","KASIH","KASAR","KASUR","KEBUN","KEDAI","KECIL","KEKAL","KELUH","KERJA","KERAS","KIKIR","KILAU","KIMIA","KIPAS","KIRIM","KISAH","KITAB","KOLAM","KORAN","KUSIR",
"LABUH","LAGAK","LAHIR","LAJUR","LAMAR","LAMPU","LANCAR","LANGIT","LANJUT","LAPAR","LAPUK","LARAS","LATAR","LAYAR","LEBAR","LELAH","LEMAS","LEPAS","LEWAT","LEMON","LICIN","LIDAH","LIMAU","LISAN","LOLOS","LUKIS","LULUS","LUMUT","LURAH","LUTUT",
"MAHAL","MAHAR","MAKAN","MAKNA","MALAM","MALAS","MANDI","MANIS","MANTAP","MARAH","MARAK","MASIH","MASUK","MERAH","MESIN","MESRA","MINUM","MIRIP","MORAL","MULUS","MURAH","MUSIM",
"NAKAL","NANAS","NAPAS","NASIB","NEKAT","NENEK","NILAI","NOMOR","NORAK","NYALA","NYATA","NYERI",
"OBRAL","OBENG","OBJEK","OMBAK","OMONG","ORBIT","ORGAN","OPINI",
"PAGAR","PAHIT","PAJAK","PAKAI","PAKSA","PANAS","PANCA","PANDU","PARAH","PASAR","PASIF","PATUH","PAYAH","PECAH","PEDAS","PEJAM","PELUK","PENAT","PERAK","PERIH","PESAN","PISAH","PISAU","POHON","PUTAR",
"RABUN","RACUN","RADAR","RAGAM","RAJUT","RAKIT","RAMAH","RAMAL","RAMBU","RANTAI","RAPAT", "RAYAP","REBUT","RETAK","REMUK","RISAU","RISET","ROKET","ROMPI","RUMAH","RUSAK","RUKUN",
"SABAR","SABUK","SADIS","SAKSI","SALAH","SALJU","SAMAR","SARAN","SARAF","SAYAP","SAYUR","SAKIT","SEDIH","SEJUK","SEHAT","SELAM","SELIP","SENJA","SENIN","SERAT","SERAM","SESAK","SETAN","SETIA","SIDIK","SIFAT","SIKAT","SILAU","SINAR","SISIK","SISIR","SOPAN","SUDAH","SULIT","SUNYI","SUPIR","SURAT","SUSUN","SYAIR",
"TABEL","TABIR","TABUR","TAKUT","TAJAM","TAKSI","TAMAN","TANDA","TANAH","TANYA","TAPAK","TARIK","TARUH","TAWAR","TEBAL","TEGAS","TEKAN","TELAN","TELAT","TELUR","TEMAN","TENAR","TEPAT","TIDUR","TIKUS","TIMUR","TINJU","TIPIS","TIRAI","TULIS","TUNDA","TURUN",
"UDANG","UDARA","UJIAN","ULANG","ULUNG","UMPAN","UNDUH","UNJUK","UNTUK","USANG","USAHA","USUNG","UTARA",
"VAKUM","VALID","VIDEO","VOKAL", "BUKIT", "BAKAT", "BAKSO",
"YAKIN","YAKNI","YATIM","PARUH",
"ZAKAT","ZAMAN","ZEBRA", "BOTAK"
];


function pick_word($list) {
    return $list[array_rand($list)];
}
function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }


if (!isset($_SESSION['game'])) {
    $_SESSION['game'] = [
        'secret' => pick_word($WORD_LIST),
        'attempts' => [], 
        'keyboard' => [], 
        'revealed' => [], 
        'score' => 0,
        'status' => 'playing' 
    ];
}


$g = &$_SESSION['game'];
if (!isset($g['secret'])) $g['secret'] = pick_word($WORD_LIST);
if (!isset($g['attempts'])) $g['attempts'] = [];
if (!isset($g['keyboard'])) $g['keyboard'] = [];
if (!isset($g['revealed'])) $g['revealed'] = [];
if (!isset($g['score'])) $g['score'] = 0;
if (!isset($g['status'])) $g['status'] = 'playing';

$cols = 5;
$rows = 6;
$msg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //RESET BUG MULU SIALL
    if (isset($_POST['action']) && $_POST['action'] === 'reset') {
        $keep = $g['score'];
        $g = [
            'secret' => pick_word($WORD_LIST),
            'attempts' => [],
            'keyboard' => [],
            'revealed' => [],
            'score' => $keep,
            'status' => 'playing'
        ];
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // PUNYA HINT
    if (isset($_POST['action']) && $_POST['action'] === 'hint' && $g['status'] === 'playing') {
        $indexes = array_values(array_diff(range(0,$cols-1), $g['revealed']));
        if (!empty($indexes)) {
            $rand = $indexes[array_rand($indexes)];
            $g['revealed'][] = $rand;
            $g['score'] -= 10;
            $msg = "Petunjuk: huruf ke-" . ($rand+1) . " adalah '" . $g['secret'][$rand] . "'. (-10 poin)";
        } else {
            $msg = "Semua posisi sudah terungkap.";
        }
    }

    
    if (isset($_POST['guess']) && $g['status'] === 'playing') {
        $guess = strtoupper(trim($_POST['guess']));
        // VALID KATA
        if (strlen($guess) !== $cols) {
            $msg = "Tebakan harus $cols huruf.";
        } elseif (!in_array($guess, $WORD_LIST)) {
            $msg = "Kata tidak ditemukan!";
        } else {
            // WARNA HURUP NDA DUPLIKATT
            $secret_chars = str_split($g['secret']);
            $guess_chars = str_split($guess);
            $colors = array_fill(0, $cols, 'red');
            $used = array_fill(0, $cols, false);

            // IJOK
            for ($i=0;$i<$cols;$i++){
                if ($guess_chars[$i] === $secret_chars[$i]) {
                    $colors[$i] = 'green';
                    $used[$i] = true;
                    $g['score'] += 10;
                    $g['keyboard'][$guess_chars[$i]] = 'green';
                } else {
                    // MARK KEYBOARD
                    if (!isset($g['keyboard'][$guess_chars[$i]])) $g['keyboard'][$guess_chars[$i]] = 'red';
                }
            }
            // NAILONGG
            for ($i=0;$i<$cols;$i++){
                if ($colors[$i] !== 'green') {
                    for ($j=0;$j<$cols;$j++){
                        if (!$used[$j] && $guess_chars[$i] === $secret_chars[$j]) {
                            $colors[$i] = 'yellow';
                            $used[$j] = true;
                            $g['score'] += 5;
                            // APGRET KEYBOARDDD
                            if ($g['keyboard'][$guess_chars[$i]] !== 'green') $g['keyboard'][$guess_chars[$i]] = 'yellow';
                            break;
                        }
                    }
                }
            }

            
            $g['attempts'][] = ['word' => $guess, 'colors' => $colors];

            // APDET WARNA KEYBOARD
            foreach ($guess_chars as $ch) {
                $curr = $g['keyboard'][$ch] ?? '';
                // TETEP IJO KLO UDAH IJO
                if ($curr === 'green') continue;
                
            }

            // CEK MENANG ATO KALAH
            if ($guess === $g['secret']) {
                $g['status'] = 'won';
                $msg = "🎉 Kamu menang! Kata: " . $g['secret'];
            } elseif (count($g['attempts']) >= $rows) {
                $g['status'] = 'lost';
                $msg = "Kalah — kata rahasia: " . $g['secret'];
            }
        }
    }
}
// ---------- YEY SELESAI ----------

// BIAR APA 
$attempts = $g['attempts'];
$keyboardState = $g['keyboard'];
$revealed = $g['revealed'];
$score = $g['score'];
$status = $g['status'];
$secret_for_front = $g['secret']; 

// TAMBAHIN JS BIAR ASOYYYYYYYYYY
$js_words = json_encode($WORD_LIST);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Letter Link</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0b0f12;
  --panel:#0f1720;
  --muted:#9aa5b1;
  --accent:#6be4c8;
  --tile:#e9eef2;
  --tile-bg:#e7eef8;
  --cell-size:64px;
}
*{box-sizing:border-box}
body{
  margin:0;
  min-height:100vh;
  font-family:Inter,system-ui,Segoe UI,Roboto,'Poppins',sans-serif;
  background: linear-gradient(180deg, #071019 0%, #0b1216 100%);
  color:#e6eef5;
  display:flex;
  align-items:flex-start;
  justify-content:center;
  padding:40px 16px;
}
/* container */
.wrap{
  width:820px; max-width:95%;
  background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  border-radius:14px;
  padding:22px;
  border:1px solid rgba(255,255,255,0.03);
  box-shadow: 0 12px 40px rgba(2,6,23,0.7);
}

/* top */
.top{
  display:flex; align-items:center; justify-content:space-between; gap:12px;
  margin-bottom:18px;
}
.title{
  display:flex; align-items:center; gap:12px;
}
.title h1{ margin:0; color:var(--accent); letter-spacing:1px; font-size:18px;}
.controls{ display:flex; gap:8px; align-items:center; }

/* small stat */
.stat{
  background: rgba(255,255,255,0.02);
  padding:8px 12px; border-radius:10px; color:var(--muted); font-weight:600; font-size:14px;
}

/* main area */
.main{ display:flex; gap:28px; align-items:flex-start; flex-wrap:wrap; }

/* board */
.board{ width: 360px; display:flex; flex-direction:column; align-items:center; }
.grid{ display:grid; grid-template-columns: repeat(5, var(--cell-size)); gap:10px; padding:8px; background: rgba(255,255,255,0.01); border-radius:12px; }
.cell{
  width:var(--cell-size); height:var(--cell-size);
  border-radius:8px; display:flex; align-items:center; justify-content:center;
  font-weight:700; font-size:22px; letter-spacing:2px; text-transform:uppercase;
  background: rgba(255,255,255,0.03); color: #cfe5ea; border: 2px solid rgba(255,255,255,0.04);
  transform-origin:center;
}
/* past attempts color classes */
.cell.green{ background:#4caf50; color:#fff; border:none; box-shadow:0 8px 20px rgba(76,175,80,0.12);}
.cell.yellow{ background:#f2c94c; color:#111; border:none; box-shadow:0 8px 20px rgba(242,201,76,0.08);}
.cell.red{ background:#d64545; color:#fff; border:none; box-shadow:0 8px 20px rgba(214,69,69,0.08);}

/* active row placeholder smaller opacity */
.cell.placeholder{ background: rgba(255,255,255,0.01); color: rgba(255,255,255,0.45); }

/* ANIMASI FLIP ASOYY */
@keyframes flip {
  0%{ transform: rotateX(0deg); }
  50%{ transform: rotateX(90deg); }
  100%{ transform: rotateX(0deg); }
}
.flip { animation: flip 480ms cubic-bezier(.2,.9,.3,1); }

/* keyboard */
.kbd-wrap{ width:420px; display:flex; flex-direction:column; align-items:center; }
.krow{ display:flex; gap:8px; margin:6px 0; }
.key{
  width:52px; height:50px; border-radius:9px; background:#e9eef8; color:#1b2430; display:flex; align-items:center; justify-content:center;
  font-weight:700; cursor:pointer; user-select:none; transition: transform .08s ease, background .18s ease, opacity .18s linear;
  box-shadow: 0 2px 0 rgba(0,0,0,0.06);
}
.key:hover{ transform: translateY(-2px); }
.key.small{ width:72px; }
.key.green{ background:#4caf50; color:#fff; }
.key.yellow{ background:#f2c94c; color:#111; }
.key.red{ background:#d64545; color:#fff; }
.key.dim{ opacity:0.35; transform:none; cursor:default; }

/* message */
.msg{ margin-top:10px; color:#ffd166; font-weight:700; min-height:20px; text-align:center; }

/* buttons */
.btn{
  background: transparent; border: 1px solid rgba(255,255,255,0.04); padding:8px 10px; border-radius:10px;
  color:var(--muted); cursor:pointer; font-weight:700;
}
.btn.primary{ background:var(--accent); color:#061214; border:none; padding:8px 14px; border-radius:10px; }

/* info panel */
.info{ width:320px; display:flex; flex-direction:column; gap:12px; }
.panel{ padding:12px; border-radius:10px; background: rgba(255,255,255,0.01); color:var(--muted); border:1px solid rgba(255,255,255,0.02); }

/* responsive */
@media (max-width:920px){
  .main{ flex-direction:column; align-items:center; }
  .board{ order:1; }
  .info{ order:2; width:100%; }
}
</style>
</head>
<body>
  <div class="wrap" role="application" aria-label="Tebak Kata">
    <div class="top">
      <div class="title">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" style="margin-right:8px">
          <rect x="1" y="1" width="22" height="22" rx="6" fill="#061214" stroke="#6be4c8" stroke-opacity="0.18"/>
          <text x="50%" y="55%" fill="#cfe5ea" font-weight="700" font-size="10" text-anchor="middle" alignment-baseline="middle">LL</text>
        </svg>
        <h1>Letter Link</h1>
      </div>

      <div class="controls">
        <div class="stat">Skor: <strong style="color:var(--accent)"><?= esc($score) ?></strong></div>
        <div class="stat">Sisa: <strong style="color:#ffd166"><?= $rows - count($attempts) ?></strong></div>

        
        <form method="post" style="display:inline;margin-left:8px;">
          <input type="hidden" name="action" value="hint">
          <button type="submit" class="btn">Get hint (-10)</button>
        </form>
        <form method="post" style="display:inline;margin-left:6px;">
          <input type="hidden" name="action" value="reset">
          <button type="submit" class="btn">Reset</button>
        </form>
      </div>
    </div>

    <div class="main">
      <div class="board">
        <div class="grid" id="grid">
          <?php
          
          $filled = count($attempts);
          foreach ($attempts as $a) {
              $w = $a['word'];
              $cols_colors = $a['colors'];
              for ($c=0;$c<$cols;$c++){
                  $ch = $w[$c];
                  $cls = 'cell '.esc($cols_colors[$c]);
                  echo "<div class='$cls'>" . esc($ch) . "</div>";
              }
          }
          
          $remaining = $rows - $filled;
          for ($r=0;$r<$remaining;$r++){
              if ($r === 0 && $g['status'] === 'playing') {
                  
                  for ($c=0;$c<$cols;$c++){
                      echo "<div class='cell placeholder' id='cell-$c'></div>";
                  }
              } else {
                  for ($c=0;$c<$cols;$c++){
                      echo "<div class='cell'></div>";
                  }
              }
          }
          ?>
        </div>

        <div class="msg" id="msg"><?= esc($msg) ?></div>

        
        <form id="guessForm" method="post" style="display:none;">
          <input type="hidden" name="guess" id="guessInput">
        </form>
      </div>

      <div class="info">
        <div class="panel">
          <div style="font-weight:700; margin-bottom:6px">Petunjuk singkat</div>
          <div>Tebak 5 huruf ya sayang • 6 kesempatan • hint mengorbankan skor </div>
          <?php if (!empty($revealed)): ?>
            <div style="margin-top:8px;color:var(--accent)">Petunjuk aktif:
              <?php foreach ($revealed as $idx) echo "<strong> " . ($idx+1) . ":" . esc($g['secret'][$idx]) . "</strong>"; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="panel">
          <div style="font-weight:700">Riwayat</div>
          <?php if (empty($attempts)): ?>
            <div style="color:var(--muted); margin-top:8px;">Belum ada tebakan.</div>
          <?php else: ?>
            <?php foreach ($attempts as $a): ?>
              <div style="display:flex; gap:6px; margin-top:8px;">
                <?php for ($i=0;$i<$cols;$i++): $ch = $a['word'][$i]; $col = $a['colors'][$i];
                    $sty = ($col==='green')? "background:#4caf50;color:#fff;padding:6px;border-radius:6px;" : (($col==='yellow')? "background:#f2c94c;color:#111;padding:6px;border-radius:6px;" : "background:#1b2430;color:#cfe5ea;padding:6px;border-radius:6px;");
                ?>
                  <div style="<?= $sty ?>"><?= esc($ch) ?></div>
                <?php endfor; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="panel">
          <?php if ($status === 'won'): ?>
            <div style="font-weight:800;color:#4caf50">Kamu Menang! 🎉</div>
            <div style="margin-top:8px;color:var(--muted)">Skor: <strong><?= esc($score) ?></strong></div>
          <?php elseif ($status === 'lost'): ?>
            <div style="font-weight:800;color:#ff6b6b">Kalah — kata: <strong><?= esc($g['secret']) ?></strong></div>
          <?php else: ?>
            <div style="font-weight:800;color:var(--muted)">Permainan berjalan</div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- KEYBOARD LAYAR -->
    <div style="display:flex;justify-content:center;margin-top:18px;">
      <div class="kbd-wrap" id="keyboard">
        <div class="krow" id="row1"></div>
        <div class="krow" id="row2"></div>
        <div class="krow" id="row3"></div>
      </div>
    </div>

  </div>

<script>
/* ============ PUNYA JS ============ */
const cols = <?= $cols ?>;
const rows = <?= $rows ?>;
let current = ""; 
const msgEl = document.getElementById('msg');
const guessInput = document.getElementById('guessInput');
const guessForm = document.getElementById('guessForm');
const keyboardState = <?= json_encode($keyboardState) ?>;
const attempts = <?= json_encode(array_map(function($a){return $a['word'];}, $attempts)) ?>;
const attempts_colors = <?= json_encode(array_map(function($a){return $a['colors'];}, $attempts)) ?>;
const gameStatus = "<?= $status ?>";
const revealed = <?= json_encode($revealed) ?>;
const secret = "<?= $secret_for_front ?>";

// VISUAL KEYBOARD
const row1 = "QWERTYUIOP".split('');
const row2 = "ASDFGHJKL".split('');
const row3 = ["Enter","Z","X","C","V","B","N","M","⌫"];

// TOMBOLL
function makeKey(label) {
    const k = document.createElement('div');
    k.className = 'key';
    k.textContent = label;
    if (keyboardState[label]) k.classList.add(keyboardState[label]);
    k.addEventListener('click', () => onKeyClick(label));
    return k;
}
const r1 = document.getElementById('row1'), r2 = document.getElementById('row2'), r3 = document.getElementById('row3');
row1.forEach(ch => r1.appendChild(makeKey(ch)));
row2.forEach(ch => r2.appendChild(makeKey(ch)));
row3.forEach(ch => r3.appendChild(makeKey(ch)));

// TOMBOL LAGI
function onKeyClick(k) {
    if (gameStatus !== 'playing') return;
    if (k === 'Enter') {
        submitGuess();
    } else if (k === '⌫') {
        current = current.slice(0,-1);
        updateActive();
    } else {
        if (current.length < cols) {
            current += k;
            updateActive();
        }
    }
}

// KEYBOARD ASELI
document.addEventListener('keydown', (ev) => {
    if (gameStatus !== 'playing') return;
    const k = ev.key;
    if (k === 'Enter') { ev.preventDefault(); submitGuess(); }
    else if (k === 'Backspace') { ev.preventDefault(); current = current.slice(0,-1); updateActive(); }
    else {
        const ch = k.toUpperCase();
        if (/^[A-Z]$/.test(ch)) {
            if (current.length < cols) { current += ch; updateActive(); }
        }
    }
});


function updateActive(){
    for (let i=0;i<cols;i++){
        const el = document.getElementById('cell-'+i);
        if (!el) continue;
        el.textContent = current[i] || '';
        
        if ((!current[i] || current[i] === '') && revealed.indexOf(i) !== -1) {
            el.textContent = secret[i];
            el.style.opacity = 0.6;
        } else {
            el.style.opacity = 1;
        }
    }
    clearMsg();
}

function clearMsg(){ msgEl.textContent = ''; }


function submitGuess(){
    if (current.length !== cols) {
        showMsg('Tebakan harus '+cols+' huruf.');
        shakeActive();
        return;
    }
    
    guessInput.value = current;
    guessForm.submit();
}

// ANIMASI SHAKE ASHAKE
function shakeActive() {
    const rowCells = [];
    for (let i=0;i<cols;i++){
        const el = document.getElementById('cell-'+i);
        if (el) rowCells.push(el);
    }
    rowCells.forEach(el => el.classList.add('shake'));
    setTimeout(()=> rowCells.forEach(el => el.classList.remove('shake')), 420);
}
function showMsg(t){ msgEl.textContent = t; setTimeout(()=>{ msgEl.textContent = ''; }, 2600); }


updateActive();




window.focus();
</script>
</body>
</html>
