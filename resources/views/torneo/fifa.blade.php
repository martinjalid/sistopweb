<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneo FIFA 2vs2</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f1923;
            color: #fff;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, #1a5c2e, #27ae60);
            padding: 22px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }
        .header h1 {
            font-size: 2rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 4px;
        }
        .header p { opacity: 0.75; margin-top: 6px; font-size: 0.9rem; letter-spacing: 1px; }

        .nav-tabs-custom {
            display: flex;
            background: #121e2b;
            border-bottom: 1px solid #1e3040;
        }
        .nav-tab {
            flex: 1;
            padding: 14px 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
        }
        .nav-tab:hover:not(.disabled) { background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.7); }
        .nav-tab.active { border-bottom-color: #27ae60; color: #27ae60; }
        .nav-tab.disabled { cursor: not-allowed; }

        .container { max-width: 960px; margin: 0 auto; padding: 24px 16px; }

        .section { display: none; }
        .section.active { display: block; }

        .section-label {
            font-size: 0.68rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            margin-bottom: 12px;
            margin-top: 8px;
        }

        /* ── PLAYER POOL ── */
        .players-pool {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 16px;
            min-height: 64px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 24px;
        }
        .player-chip {
            background: rgba(255,255,255,0.08);
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 7px 18px;
            cursor: pointer;
            transition: all 0.18s;
            font-weight: 700;
            font-size: 0.9rem;
            user-select: none;
        }
        .player-chip:hover { background: rgba(255,255,255,0.14); transform: translateY(-2px); }
        .player-chip.selected {
            border-color: #27ae60;
            background: rgba(39,174,96,0.18);
            color: #2ecc71;
            transform: translateY(-2px);
        }

        /* ── TEAM CARDS ── */
        .teams-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }
        .team-card {
            border-radius: 12px;
            padding: 14px;
            min-height: 120px;
            border: 2px solid rgba(255,255,255,0.08);
            transition: border-color 0.2s;
        }
        .team-card.full { border-style: solid; }
        .team-card:not(.full) { border-style: dashed; }

        .team-name-input {
            background: transparent;
            border: none;
            border-bottom: 2px solid;
            color: white;
            font-size: 1.05rem;
            font-weight: 800;
            width: 100%;
            margin-bottom: 10px;
            outline: none;
            padding-bottom: 3px;
        }
        .team-player-slot {
            background: rgba(255,255,255,0.04);
            border: 1px dashed rgba(255,255,255,0.15);
            border-radius: 7px;
            padding: 7px 10px;
            margin: 5px 0;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.35);
            transition: all 0.15s;
            min-height: 33px;
        }
        .team-player-slot.filled {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.2);
            color: white;
            cursor: pointer;
        }
        .team-player-slot.filled:hover {
            background: rgba(231,76,60,0.15);
            border-color: rgba(231,76,60,0.4);
        }
        .team-player-slot.droppable {
            border-color: rgba(255,255,255,0.4);
            cursor: pointer;
            color: rgba(255,255,255,0.6);
        }

        /* ── BUTTONS ── */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.18s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn:hover:not(:disabled) { transform: translateY(-1px); }
        .btn:disabled { opacity: 0.35; cursor: not-allowed; transform: none; }
        .btn-green {
            background: linear-gradient(135deg, #1a5c2e, #27ae60);
            color: white;
            box-shadow: 0 4px 14px rgba(39,174,96,0.3);
        }
        .btn-secondary {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.15);
        }
        .btn-danger { background: rgba(192,57,43,0.7); color: white; }
        .actions-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 6px; }

        /* ── MATCH CARDS ── */
        .round-header {
            text-align: center;
            margin: 22px 0 10px;
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #27ae60;
            font-weight: 700;
        }
        .match-card {
            background: rgba(255,255,255,0.035);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: background 0.2s;
        }
        .match-card:hover { background: rgba(255,255,255,0.055); }
        .match-team { flex: 1; }
        .match-team.right { text-align: left; }
        .match-team:not(.right) { text-align: right; }

        .team-name-display { font-weight: 800; font-size: 0.97rem; }
        .team-players-display { font-size: 0.72rem; color: rgba(255,255,255,0.4); margin-top: 2px; }

        .match-score { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
        .score-input {
            width: 48px; height: 48px;
            text-align: center;
            font-size: 1.5rem; font-weight: 900;
            background: rgba(255,255,255,0.07);
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 9px;
            color: white;
            outline: none;
            transition: all 0.2s;
        }
        .score-input:focus { border-color: #27ae60; background: rgba(39,174,96,0.1); }
        .score-sep { font-size: 1.3rem; color: rgba(255,255,255,0.2); font-weight: 900; }

        .match-card.t1-win .match-team:not(.right) .team-name-display { color: #2ecc71; }
        .match-card.t2-win .match-team.right .team-name-display { color: #2ecc71; }
        .match-card.draw .match-card-inner { opacity: 0.85; }

        .color-dot {
            width: 8px; height: 8px; border-radius: 50%;
            display: inline-block; margin: 0 6px; vertical-align: middle;
        }

        /* ── STANDINGS ── */
        .standings-table {
            width: 100%; border-collapse: collapse; font-size: 0.88rem;
        }
        .standings-table th {
            padding: 9px 10px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.08);
            font-size: 0.65rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: rgba(255,255,255,0.35);
            font-weight: 700;
        }
        .standings-table th:first-child { text-align: left; }
        .standings-table td {
            padding: 12px 10px; text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .standings-table td:first-child { text-align: left; }
        .standings-table tr:hover td { background: rgba(255,255,255,0.025); }

        .pos-badge {
            width: 24px; height: 24px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.75rem; margin-right: 8px; flex-shrink: 0;
        }
        .pos-1 { background: #f1c40f; color: #000; }
        .pos-2 { background: #9ea7ad; color: #000; }
        .pos-3 { background: #b55e2c; color: #fff; }
        .pos-4 { background: rgba(255,255,255,0.08); color: rgba(255,255,255,0.4); }

        .pts-pill {
            background: #27ae60; color: white;
            font-weight: 800; padding: 3px 11px;
            border-radius: 20px; font-size: 0.82rem;
        }
        .gd-pos { color: #2ecc71; }
        .gd-neg { color: #e74c3c; }

        /* ── BRACKET ── */
        .bracket-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .bracket-match {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        .bracket-label {
            padding: 7px 13px;
            font-size: 0.62rem; letter-spacing: 2px;
            text-transform: uppercase; color: rgba(255,255,255,0.3);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-weight: 700;
        }
        .bracket-team {
            padding: 11px 14px;
            display: flex; justify-content: space-between; align-items: center;
            font-weight: 700; font-size: 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: background 0.15s;
        }
        .bracket-team:last-child { border-bottom: none; }
        .bracket-team.winner { background: rgba(39,174,96,0.15); color: #2ecc71; }
        .bracket-score {
            width: 36px; height: 32px;
            text-align: center; font-size: 1rem; font-weight: 800;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 6px; color: white; outline: none;
            transition: all 0.18s;
        }
        .bracket-score:focus { border-color: #27ae60; }

        .champ-banner {
            text-align: center;
            padding: 32px 20px;
            background: linear-gradient(135deg, rgba(241,196,15,0.12), rgba(241,196,15,0.04));
            border: 1px solid rgba(241,196,15,0.3);
            border-radius: 16px;
            margin-top: 20px;
        }
        .champ-banner .trophy { font-size: 3.5rem; }
        .champ-banner .title { font-size: 1.4rem; font-weight: 900; color: #f1c40f; margin: 10px 0 6px; letter-spacing: 2px; }
        .champ-banner .team  { font-size: 1.2rem; font-weight: 700; }
        .champ-banner .players { color: rgba(255,255,255,0.45); margin-top: 5px; font-size: 0.9rem; }

        .alert {
            border-radius: 9px; padding: 11px 14px;
            font-size: 0.84rem; margin: 14px 0;
        }
        .alert-info { background: rgba(52,152,219,0.1); border: 1px solid rgba(52,152,219,0.25); color: rgba(255,255,255,0.65); }
        .alert-success { background: rgba(39,174,96,0.1); border: 1px solid rgba(39,174,96,0.3); color: #2ecc71; }

        @media (max-width: 580px) {
            .teams-grid { grid-template-columns: 1fr; }
            .header h1 { font-size: 1.4rem; letter-spacing: 2px; }
            .bracket-grid { grid-template-columns: 1fr; }
            .match-card { gap: 7px; padding: 10px 12px; }
            .score-input { width: 42px; height: 42px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>⚽ Torneo FIFA 2vs2 ⚽</h1>
    <p>8 Jugadores &nbsp;•&nbsp; Todos Contra Todos &nbsp;•&nbsp; Playoffs</p>
</div>

<div class="nav-tabs-custom">
    <div class="nav-tab active"  id="tab-equipos"  onclick="goTab('equipos')">1. Equipos</div>
    <div class="nav-tab disabled" id="tab-fixture"  onclick="goTab('fixture')">2. Fixture</div>
    <div class="nav-tab disabled" id="tab-tabla"    onclick="goTab('tabla')">3. Tabla</div>
    <div class="nav-tab disabled" id="tab-playoffs" onclick="goTab('playoffs')">4. Playoffs</div>
</div>

<div class="container">

    <!-- ═══ EQUIPOS ═══ -->
    <div class="section active" id="section-equipos">
        <div class="section-label">Jugadores sin equipo — click para seleccionar</div>
        <div id="players-pool" class="players-pool"></div>

        <div class="section-label">Equipos — seleccioná un jugador y luego el equipo donde colocarlo</div>
        <div class="teams-grid" id="teams-grid"></div>

        <div class="actions-bar">
            <button class="btn btn-secondary" onclick="randomTeams()">🎲 Aleatorio</button>
            <button class="btn btn-secondary" onclick="resetTeams()">↩ Reiniciar</button>
            <button class="btn btn-green"     id="btn-start" onclick="startTournament()">▶ Comenzar Torneo</button>
        </div>
    </div>

    <!-- ═══ FIXTURE ═══ -->
    <div class="section" id="section-fixture">
        <div id="fixture-content"></div>
        <div class="actions-bar" style="margin-top:18px">
            <button class="btn btn-secondary" onclick="goTab('equipos')">← Equipos</button>
            <button class="btn btn-green"     onclick="goTab('tabla')">Ver Tabla →</button>
        </div>
    </div>

    <!-- ═══ TABLA ═══ -->
    <div class="section" id="section-tabla">
        <div id="tabla-content"></div>
        <div class="actions-bar" style="margin-top:18px">
            <button class="btn btn-secondary" onclick="goTab('fixture')">← Fixture</button>
            <button class="btn btn-green"     id="btn-playoffs" onclick="goTab('playoffs')">Playoffs →</button>
        </div>
    </div>

    <!-- ═══ PLAYOFFS ═══ -->
    <div class="section" id="section-playoffs">
        <div id="playoffs-content"></div>
        <div class="actions-bar" style="margin-top:18px">
            <button class="btn btn-secondary" onclick="goTab('tabla')">← Tabla</button>
            <button class="btn btn-danger"    onclick="resetAll()">🔄 Nuevo Torneo</button>
        </div>
    </div>

</div><!-- /container -->

<script>
// ─────────────────────────────────────────────────────────────────────────────
//  CONSTANTS
// ─────────────────────────────────────────────────────────────────────────────
const COLORS    = ['#e74c3c','#3498db','#27ae60','#f39c12'];
const COLORS_BG = ['rgba(231,76,60,.12)','rgba(52,152,219,.12)','rgba(39,174,96,.12)','rgba(243,156,18,.12)'];

const DEFAULT_PLAYERS = ['Galle','Wel','Bon','Alfa','Zurdo','Vicho','Mauro','Martin'];

// Round-robin for 4 teams → 3 jornadas × 2 partidos
const SCHEDULE = [
    {round:1, matches:[{t1:0,t2:1},{t1:2,t2:3}]},
    {round:2, matches:[{t1:0,t2:2},{t1:1,t2:3}]},
    {round:3, matches:[{t1:0,t2:3},{t1:1,t2:2}]},
];

// ─────────────────────────────────────────────────────────────────────────────
//  STATE
// ─────────────────────────────────────────────────────────────────────────────
const STORAGE_KEY = 'fifa_torneo_v2';

function defaultState() {
    return {
        players: [...DEFAULT_PLAYERS],
        teams: [
            {name:'Equipo 1', players:[]},
            {name:'Equipo 2', players:[]},
            {name:'Equipo 3', players:[]},
            {name:'Equipo 4', players:[]},
        ],
        scores: {},                  // key "R-T1-T2" → {g1,g2}
        playoffs: {
            semi1: {t1:null,t2:null,g1:null,g2:null},
            semi2: {t1:null,t2:null,g1:null,g2:null},
            final: {t1:null,t2:null,g1:null,g2:null},
            third: {t1:null,t2:null,g1:null,g2:null},
        },
        started: false,
        selected: null,   // selected player name
        tab: 'equipos',
    };
}

let S = (()=>{ try{ const r=localStorage.getItem(STORAGE_KEY); return r?JSON.parse(r):defaultState(); } catch(e){ return defaultState(); } })();

function save(){ try{ localStorage.setItem(STORAGE_KEY, JSON.stringify(S)); } catch(e){} }

// ─────────────────────────────────────────────────────────────────────────────
//  HELPERS
// ─────────────────────────────────────────────────────────────────────────────
const mKey = (r,t1,t2) => `${r}-${t1}-${t2}`;

function assignedPlayers(){ return S.teams.flatMap(t=>t.players); }

function calcStandings(){
    const rows = S.teams.map((t,i)=>({idx:i,name:t.name,players:t.players,W:0,D:0,L:0,GF:0,GA:0,pts:0}));
    SCHEDULE.forEach(rd=>rd.matches.forEach(m=>{
        const sc = S.scores[mKey(rd.round,m.t1,m.t2)];
        if(sc && sc.g1!==null && sc.g2!==null){
            const g1=+sc.g1, g2=+sc.g2;
            rows[m.t1].GF+=g1; rows[m.t1].GA+=g2;
            rows[m.t2].GF+=g2; rows[m.t2].GA+=g1;
            if(g1>g2){  rows[m.t1].W++; rows[m.t1].pts+=3; rows[m.t2].L++; }
            else if(g2>g1){ rows[m.t2].W++; rows[m.t2].pts+=3; rows[m.t1].L++; }
            else { rows[m.t1].D++; rows[m.t1].pts++; rows[m.t2].D++; rows[m.t2].pts++; }
        }
    }));
    return rows.sort((a,b)=>{
        if(b.pts!==a.pts) return b.pts-a.pts;
        const gda=a.GF-a.GA, gdb=b.GF-b.GA;
        if(gdb!==gda) return gdb-gda;
        return b.GF-a.GF;
    });
}

function allPlayed(){
    return SCHEDULE.every(rd=>rd.matches.every(m=>{
        const sc=S.scores[mKey(rd.round,m.t1,m.t2)];
        return sc && sc.g1!==null && sc.g2!==null;
    }));
}

function bracketWinner(m){
    if(m.g1===null||m.g2===null) return null;
    if(+m.g1>+m.g2) return m.t1;
    if(+m.g2>+m.g1) return m.t2;
    return null;
}
function bracketLoser(m){
    const w=bracketWinner(m);
    if(w===null) return null;
    return w===m.t1 ? m.t2 : m.t1;
}

// ─────────────────────────────────────────────────────────────────────────────
//  EQUIPOS SECTION
// ─────────────────────────────────────────────────────────────────────────────
function renderEquipos(){
    const taken = assignedPlayers();
    const free  = S.players.filter(p=>!taken.includes(p));

    // Pool
    const pool = document.getElementById('players-pool');
    if(free.length===0){
        pool.innerHTML = '<span style="color:rgba(255,255,255,.3);font-size:.85rem">Todos los jugadores tienen equipo ✓</span>';
    } else {
        pool.innerHTML = free.map(p=>{
            const sel = S.selected===p;
            return `<div class="player-chip${sel?' selected':''}" onclick="selectPlayer('${p}')">${p}</div>`;
        }).join('');
    }

    // Teams
    const grid = document.getElementById('teams-grid');
    grid.innerHTML = S.teams.map((team,i)=>{
        const full = team.players.length===2;
        return `<div class="team-card${full?' full':''}" style="background:${COLORS_BG[i]};border-color:${full?COLORS[i]+'88':'rgba(255,255,255,.08)'}">
            <input class="team-name-input" style="border-bottom-color:${COLORS[i]}"
                   value="${escHtml(team.name)}"
                   onchange="renameTeam(${i},this.value)">
            ${[0,1].map(slot=>{
                const pl = team.players[slot];
                if(pl){
                    return `<div class="team-player-slot filled" title="Click para quitar" onclick="removePlayer(${i},'${pl}')">
                        <span style="color:${COLORS[i]}">●</span> ${escHtml(pl)}
                        <span style="float:right;opacity:.3;font-size:.7rem">✕</span>
                    </div>`;
                }
                const canDrop = S.selected && !taken.includes(S.selected);
                return `<div class="team-player-slot${canDrop?' droppable':''}"
                    onclick="${canDrop?`addPlayer(${i})`:''}">
                    ${canDrop?'+ Agregar aquí':'Jugador '+(slot+1)}
                </div>`;
            }).join('')}
        </div>`;
    }).join('');

    const ready = S.teams.every(t=>t.players.length===2);
    document.getElementById('btn-start').disabled = !ready;
}

function selectPlayer(name){
    S.selected = S.selected===name ? null : name;
    renderEquipos();
}

function addPlayer(teamIdx){
    if(!S.selected) return;
    const team = S.teams[teamIdx];
    if(team.players.length>=2) return;
    if(assignedPlayers().includes(S.selected)) return;
    team.players.push(S.selected);
    S.selected = null;
    save(); renderEquipos();
}

function removePlayer(teamIdx, name){
    S.teams[teamIdx].players = S.teams[teamIdx].players.filter(p=>p!==name);
    save(); renderEquipos();
}

function renameTeam(idx, val){
    S.teams[idx].name = val.trim()||`Equipo ${idx+1}`;
    save();
}

function randomTeams(){
    const shuffled = [...S.players].sort(()=>Math.random()-.5);
    S.teams = S.teams.map((t,i)=>({...t, players:[shuffled[i*2], shuffled[i*2+1]]}));
    S.selected = null;
    save(); renderEquipos();
}

function resetTeams(){
    S.teams = S.teams.map(t=>({...t, players:[]}));
    S.selected = null;
    save(); renderEquipos();
}

function startTournament(){
    if(!S.teams.every(t=>t.players.length===2)) return;
    S.started = true;
    save();
    unlockTabs();
    goTab('fixture');
}

// ─────────────────────────────────────────────────────────────────────────────
//  FIXTURE SECTION
// ─────────────────────────────────────────────────────────────────────────────
function renderFixture(){
    let html = '';
    SCHEDULE.forEach(rd=>{
        html += `<div class="round-header">— Jornada ${rd.round} —</div>`;
        rd.matches.forEach(m=>{
            const key  = mKey(rd.round,m.t1,m.t2);
            const sc   = S.scores[key]||{g1:'',g2:''};
            const t1   = S.teams[m.t1], t2=S.teams[m.t2];
            const g1   = sc.g1!==null&&sc.g1!=='' ? +sc.g1 : null;
            const g2   = sc.g2!==null&&sc.g2!=='' ? +sc.g2 : null;
            const done = g1!==null && g2!==null;
            let cls = '';
            if(done){ cls = g1>g2?'t1-win': g2>g1?'t2-win':'draw'; }
            html += `
            <div class="match-card ${cls}">
                <div class="match-team">
                    <div class="team-name-display">
                        <span class="color-dot" style="background:${COLORS[m.t1]}"></span>${escHtml(t1.name)}
                    </div>
                    <div class="team-players-display">${escHtml(t1.players.join(' & '))}</div>
                </div>
                <div class="match-score">
                    <input class="score-input" type="number" min="0" max="30"
                           value="${sc.g1!==null?sc.g1:''}"
                           onchange="setScore('${key}','g1',this.value)" placeholder="0">
                    <span class="score-sep">–</span>
                    <input class="score-input" type="number" min="0" max="30"
                           value="${sc.g2!==null?sc.g2:''}"
                           onchange="setScore('${key}','g2',this.value)" placeholder="0">
                </div>
                <div class="match-team right">
                    <div class="team-name-display">
                        ${escHtml(t2.name)}<span class="color-dot" style="background:${COLORS[m.t2]};margin-left:6px"></span>
                    </div>
                    <div class="team-players-display">${escHtml(t2.players.join(' & '))}</div>
                </div>
            </div>`;
        });
    });
    if(allPlayed()){
        html += `<div class="alert alert-success">✓ ¡Todos los partidos jugados! Revisá la Tabla y avanzá a los Playoffs.</div>`;
    }
    document.getElementById('fixture-content').innerHTML = html;
}

function setScore(key, side, val){
    if(!S.scores[key]) S.scores[key]={g1:null,g2:null};
    S.scores[key][side] = val==='' ? null : +val;
    save();
    if(document.getElementById('section-tabla').classList.contains('active')) renderTabla();
}

// ─────────────────────────────────────────────────────────────────────────────
//  TABLA SECTION
// ─────────────────────────────────────────────────────────────────────────────
function renderTabla(){
    const rows   = calcStandings();
    const badges = ['pos-1','pos-2','pos-3','pos-4'];

    let html = `<table class="standings-table"><thead>
        <tr>
            <th style="text-align:left">Equipo</th>
            <th>PJ</th><th>G</th><th>E</th><th>P</th>
            <th>GF</th><th>GA</th><th>DG</th><th>PTS</th>
        </tr></thead><tbody>`;

    rows.forEach((r,pos)=>{
        const pj = r.W+r.D+r.L;
        const gd = r.GF-r.GA;
        const gdStr = (gd>0?'+':'')+gd;
        const gdCls = gd>0?'gd-pos':gd<0?'gd-neg':'';
        html += `<tr>
            <td>
                <span class="pos-badge ${badges[pos]}">${pos+1}</span>
                <span class="color-dot" style="background:${COLORS[r.idx]}"></span>
                <strong>${escHtml(r.name)}</strong>
                <span style="font-size:.72rem;color:rgba(255,255,255,.35);margin-left:6px">${escHtml(r.players.join(' & '))}</span>
            </td>
            <td>${pj}</td><td>${r.W}</td><td>${r.D}</td><td>${r.L}</td>
            <td>${r.GF}</td><td>${r.GA}</td>
            <td class="${gdCls}">${gdStr}</td>
            <td><span class="pts-pill">${r.pts}</span></td>
        </tr>`;
    });
    html += '</tbody></table>';

    if(!allPlayed()){
        html += `<div class="alert alert-info" style="margin-top:14px">Ingresá los resultados en el Fixture para completar la tabla.</div>`;
    }
    document.getElementById('tabla-content').innerHTML = html;

    const btnPO = document.getElementById('btn-playoffs');
    btnPO.disabled = !allPlayed();
}

// ─────────────────────────────────────────────────────────────────────────────
//  PLAYOFFS SECTION
// ─────────────────────────────────────────────────────────────────────────────
function renderPlayoffs(){
    if(!allPlayed()){
        document.getElementById('playoffs-content').innerHTML =
            `<div class="alert alert-info">Completá todos los partidos del fixture para habilitar los playoffs.</div>`;
        return;
    }

    const standings = calcStandings();
    const po = S.playoffs;

    // Auto-seed semi-finals
    if(po.semi1.t1===null){
        po.semi1.t1 = standings[0].idx;  // 1ro
        po.semi1.t2 = standings[3].idx;  // 4to
        po.semi2.t1 = standings[1].idx;  // 2do
        po.semi2.t2 = standings[2].idx;  // 3ro
        save();
    }

    const s1w=bracketWinner(po.semi1), s1l=bracketLoser(po.semi1);
    const s2w=bracketWinner(po.semi2), s2l=bracketLoser(po.semi2);

    if(s1w!==null && s2w!==null && po.final.t1===null){
        po.final.t1=s1w; po.final.t2=s2w;
        po.third.t1=s1l; po.third.t2=s2l;
        save();
    }

    let html = '';

    html += `<div class="round-header">— Semifinales —</div>
    <div class="bracket-grid">
        ${bracketMatchHTML(po.semi1,'1ro vs 4to','semi1')}
        ${bracketMatchHTML(po.semi2,'2do vs 3ro','semi2')}
    </div>`;

    if(s1w!==null && s2w!==null){
        html += `<div class="round-header">— Final & 3er Puesto —</div>
        <div class="bracket-grid">
            ${bracketMatchHTML(po.third,'🥉 3er Puesto','third')}
            ${bracketMatchHTML(po.final,'🏆 Gran Final','final')}
        </div>`;
    }

    const champ = bracketWinner(po.final);
    if(champ!==null){
        const ct = S.teams[champ];
        html += `<div class="champ-banner">
            <div class="trophy">🏆</div>
            <div class="title">¡CAMPEONES!</div>
            <div class="team">${escHtml(ct.name)}</div>
            <div class="players">${escHtml(ct.players.join(' & '))}</div>
        </div>`;
    }

    document.getElementById('playoffs-content').innerHTML = html;
}

function bracketMatchHTML(m, label, key){
    const t1 = m.t1!==null ? S.teams[m.t1] : null;
    const t2 = m.t2!==null ? S.teams[m.t2] : null;
    if(!t1||!t2){
        return `<div class="bracket-match">
            <div class="bracket-label">${label}</div>
            <div style="padding:20px;text-align:center;color:rgba(255,255,255,.25);font-size:.8rem">Pendiente de semifinal</div>
        </div>`;
    }
    const w = bracketWinner(m);
    const g1 = m.g1!==null?m.g1:'', g2 = m.g2!==null?m.g2:'';
    return `<div class="bracket-match">
        <div class="bracket-label">${label}</div>
        <div class="bracket-team${w===m.t1?' winner':''}">
            <span><span class="color-dot" style="background:${COLORS[m.t1]}"></span>${escHtml(t1.name)}</span>
            <input class="bracket-score" type="number" min="0" max="30" value="${g1}"
                   onchange="setBracketScore('${key}','g1',this.value)" placeholder="0">
        </div>
        <div class="bracket-team${w===m.t2?' winner':''}">
            <span><span class="color-dot" style="background:${COLORS[m.t2]}"></span>${escHtml(t2.name)}</span>
            <input class="bracket-score" type="number" min="0" max="30" value="${g2}"
                   onchange="setBracketScore('${key}','g2',this.value)" placeholder="0">
        </div>
    </div>`;
}

function setBracketScore(matchKey, side, val){
    S.playoffs[matchKey][side] = val==='' ? null : +val;
    if(matchKey==='semi1'||matchKey==='semi2'){
        S.playoffs.final = {t1:null,t2:null,g1:null,g2:null};
        S.playoffs.third = {t1:null,t2:null,g1:null,g2:null};
    }
    save(); renderPlayoffs();
}

// ─────────────────────────────────────────────────────────────────────────────
//  NAVIGATION
// ─────────────────────────────────────────────────────────────────────────────
function unlockTabs(){
    document.querySelectorAll('.nav-tab').forEach(t=>t.classList.remove('disabled'));
}

function goTab(tab){
    if(!S.started && tab!=='equipos') return;
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.querySelectorAll('.nav-tab').forEach(t=>t.classList.remove('active'));
    document.getElementById('section-'+tab).classList.add('active');
    document.getElementById('tab-'+tab).classList.add('active');
    S.tab = tab; save();
    if(tab==='fixture')  renderFixture();
    if(tab==='tabla')    renderTabla();
    if(tab==='playoffs') renderPlayoffs();
}

function resetAll(){
    if(!confirm('¿Seguro que querés empezar un nuevo torneo? Se borrarán todos los resultados.')) return;
    localStorage.removeItem(STORAGE_KEY);
    location.reload();
}

// ─────────────────────────────────────────────────────────────────────────────
//  UTILS
// ─────────────────────────────────────────────────────────────────────────────
function escHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

// ─────────────────────────────────────────────────────────────────────────────
//  INIT
// ─────────────────────────────────────────────────────────────────────────────
(function init(){
    if(S.started) unlockTabs();
    renderEquipos();
    const t = S.tab||'equipos';
    goTab(S.started && t!=='equipos' ? t : 'equipos');
})();
</script>
</body>
</html>
