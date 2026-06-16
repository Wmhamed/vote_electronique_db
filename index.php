<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Vote Électronique</title>
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:   #1a56db;
            --primary-d: #1341a8;
            --accent:    #f59e0b;
            --success:   #059669;
            --danger:    #dc2626;
            --bg:        #f1f5f9;
            --card:      #ffffff;
            --text:      #1e293b;
            --muted:     #64748b;
            --border:    #e2e8f0;
            --radius:    14px;
            --shadow:    0 4px 24px rgba(0,0,0,.09);
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ===== HEADER ===== */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%);
            color: #fff;
            padding: 1.25rem 1rem;
            text-align: center;
            box-shadow: 0 2px 12px rgba(26,86,219,.3);
        }
        header h1 { font-size: clamp(1.3rem, 4vw, 2rem); font-weight: 700; }
        header p  { font-size: .95rem; opacity: .85; margin-top: .3rem; }

        /* ===== NAV TABS ===== */
        nav {
            display: flex;
            justify-content: center;
            gap: .5rem;
            padding: 1rem;
            flex-wrap: wrap;
        }
        nav button {
            padding: .55rem 1.4rem;
            border: 2px solid var(--primary);
            border-radius: 50px;
            background: transparent;
            color: var(--primary);
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }
        nav button.active,
        nav button:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ===== SECTIONS ===== */
        .section { display: none; padding: 1rem; max-width: 1100px; margin: 0 auto; }
        .section.active { display: block; }

        /* ===== CANDIDATE GRID ===== */
        .candidates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            display: flex;
            flex-direction: column;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 32px rgba(0,0,0,.13); }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #dde;
        }
        .card-body { padding: 1.1rem; flex: 1; display: flex; flex-direction: column; gap: .6rem; }
        .card-body h3 { font-size: 1.1rem; color: var(--primary); }
        .card-body p  { font-size: .88rem; color: var(--muted); line-height: 1.5; flex: 1; }

        .btn {
            display: inline-block;
            padding: .6rem 1.2rem;
            border-radius: 8px;
            border: none;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s, transform .1s;
            text-align: center;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-d); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #047857; }
        .btn-full { width: 100%; }

        /* ===== VOTE FORM ===== */
        .form-card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2rem;
            max-width: 540px;
            margin: 1rem auto;
        }
        .form-card h2 { margin-bottom: 1.4rem; color: var(--primary); }

        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-weight: 600; margin-bottom: .4rem; font-size: .95rem; }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: .65rem .9rem;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color .2s;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus { border-color: var(--primary); }

        /* ===== MESSAGES ===== */
        .alert {
            padding: 1rem 1.2rem;
            border-radius: 8px;
            margin: 1rem 0;
            font-weight: 500;
            display: none;
        }
        .alert.show { display: block; }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid var(--success); }
        .alert-danger  { background: #fee2e2; color: #991b1b; border-left: 4px solid var(--danger); }
        .alert-warning { background: #fef3c7; color: #92400e; border-left: 4px solid var(--accent); }

        /* ===== RESULTS TABLE ===== */
        .results-card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-top: 1rem;
            overflow-x: auto;
        }
        .results-card h2 { color: var(--primary); margin-bottom: 1.2rem; }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: var(--primary);
            color: #fff;
            padding: .75rem 1rem;
            text-align: left;
            font-size: .9rem;
        }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: .75rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }

        .progress-bar {
            background: #e2e8f0;
            border-radius: 50px;
            height: 10px;
            min-width: 80px;
        }
        .progress-fill {
            height: 100%;
            border-radius: 50px;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
            transition: width .6s ease;
        }
        .badge-1 { color: #b45309; font-weight: 700; }
        .badge-2 { color: var(--muted); font-weight: 700; }
        .badge-3 { color: #92400e; font-weight: 700; }

        .total-info {
            margin-top: 1rem;
            text-align: right;
            color: var(--muted);
            font-size: .9rem;
        }

        /* ===== LOADING ===== */
        .spinner {
            text-align: center;
            padding: 2rem;
            color: var(--muted);
        }
        .spinner::after {
            content: '';
            display: inline-block;
            width: 36px; height: 36px;
            border: 4px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .7s linear infinite;
            margin-top: .5rem;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            .form-card { padding: 1.3rem; }
            thead th, tbody td { padding: .5rem .7rem; font-size: .85rem; }
        }
    </style>
</head>
<body>

<header>
    <h1>🗳️ Vote Électronique</h1>
    <p>Élection du délégué de promotion</p>
</header>

<nav>
    <button class="active" onclick="showSection('candidats')">👥 Candidats</button>
    <button onclick="showSection('voter')">🗳️ Voter</button>
    <button onclick="showSection('resultats', true)">📊 Résultats</button>
</nav>

<!-- ===== SECTION CANDIDATS ===== -->
<section id="candidats" class="section active">
    <div id="candidats-container">
        <div class="spinner"><br>Chargement des candidats…</div>
    </div>
</section>

<!-- ===== SECTION VOTE ===== -->
<section id="voter" class="section">
    <div class="form-card">
        <h2>📋 Formulaire de Vote</h2>

        <div id="vote-alert" class="alert"></div>

        <div class="form-group">
            <label for="id_etudiant">🎓 Identifiant étudiant</label>
            <input type="text" id="id_etudiant" placeholder="Ex : ETU-2024-001" maxlength="20">
        </div>

        <div class="form-group">
            <label for="id_candidat">🙋 Choisir un candidat</label>
            <select id="id_candidat">
                <option value="">-- Sélectionner un candidat --</option>
            </select>
        </div>

        <button class="btn btn-primary btn-full" onclick="soumettrVote()">
            ✅ Soumettre mon vote
        </button>
    </div>
</section>

<!-- ===== SECTION RÉSULTATS ===== -->
<section id="resultats" class="section">
    <div class="results-card">
        <h2>📊 Résultats du Scrutin</h2>
        <div id="resultats-container">
            <div class="spinner"><br>Chargement des résultats…</div>
        </div>
    </div>
</section>

<script>
    // ─── Helpers ────────────────────────────────────────────────────────────────

    function showSection(id, reload = false) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        event.currentTarget.classList.add('active');
        if (id === 'candidats' || reload) {
            if (id === 'candidats') loadCandidats();
            if (id === 'resultats') loadResultats();
        }
    }

    function showAlert(el, type, msg) {
        el.className = 'alert alert-' + type + ' show';
        el.textContent = msg;
    }

    // ─── Candidats ──────────────────────────────────────────────────────────────

    let candidatsData = [];

    async function loadCandidats() {
        const container = document.getElementById('candidats-container');
        container.innerHTML = '<div class="spinner"><br>Chargement des candidats…</div>';

        try {
            const res  = await fetch('get_candidats.php');
            const data = await res.json();

            if (!data.success || !data.candidats.length) {
                container.innerHTML = '<p style="text-align:center;color:var(--muted);padding:2rem">Aucun candidat disponible.</p>';
                return;
            }

            candidatsData = data.candidats;
            populateCandidatSelect();

            container.innerHTML = '<div class="candidates-grid">' +
                data.candidats.map(c => `
                    <div class="card">
                        <img src="${escHtml(c.photo)}" alt="${escHtml(c.nom)}"
                             onerror="this.src='https://via.placeholder.com/300x180?text=Photo'">
                        <div class="card-body">
                            <h3>${escHtml(c.nom)}</h3>
                            <p>${escHtml(c.programme)}</p>
                            <button class="btn btn-primary btn-full"
                                    onclick="voterPour(${c.id}, '${escHtml(c.nom)}')">
                                🗳️ Voter
                            </button>
                        </div>
                    </div>`).join('') +
                '</div>';

        } catch {
            container.innerHTML = '<p style="color:var(--danger);text-align:center;padding:2rem">Erreur de chargement.</p>';
        }
    }

    function populateCandidatSelect() {
        const sel = document.getElementById('id_candidat');
        sel.innerHTML = '<option value="">-- Sélectionner un candidat --</option>';
        candidatsData.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = c.nom;
            sel.appendChild(opt);
        });
    }

    function voterPour(id, nom) {
        document.getElementById('id_candidat').value = id;
        // Basculer vers la section vote
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('nav button').forEach(b => b.classList.remove('active'));
        document.getElementById('voter').classList.add('active');
        document.querySelectorAll('nav button')[1].classList.add('active');
        document.getElementById('id_etudiant').focus();
    }

    // ─── Soumettre le vote ───────────────────────────────────────────────────────

    async function soumettrVote() {
        const alertEl     = document.getElementById('vote-alert');
        const id_etudiant = document.getElementById('id_etudiant').value.trim();
        const id_candidat = document.getElementById('id_candidat').value;

        alertEl.className = 'alert'; // reset

        if (!id_etudiant) { showAlert(alertEl, 'danger', '⚠️ Veuillez saisir votre identifiant étudiant.'); return; }
        if (!id_candidat) { showAlert(alertEl, 'danger', '⚠️ Veuillez sélectionner un candidat.'); return; }

        try {
            const form = new FormData();
            form.append('id_etudiant', id_etudiant);
            form.append('id_candidat', id_candidat);

            const res  = await fetch('voter.php', { method: 'POST', body: form });
            const data = await res.json();

            if (data.success) {
                showAlert(alertEl, 'success', '🎉 ' + data.message);
                document.getElementById('id_etudiant').value = '';
                document.getElementById('id_candidat').value = '';
            } else if (data.already_voted) {
                showAlert(alertEl, 'warning', '⚠️ ' + data.message);
            } else {
                showAlert(alertEl, 'danger', '❌ ' + data.message);
            }

        } catch {
            showAlert(alertEl, 'danger', '❌ Erreur réseau. Veuillez réessayer.');
        }
    }

    // ─── Résultats ───────────────────────────────────────────────────────────────

    async function loadResultats() {
        const container = document.getElementById('resultats-container');
        container.innerHTML = '<div class="spinner"><br>Chargement des résultats…</div>';

        try {
            const res  = await fetch('resultats.php');
            const data = await res.json();

            if (!data.success) {
                container.innerHTML = '<p style="color:var(--danger)">Erreur de chargement.</p>';
                return;
            }

            const medals = ['🥇', '🥈', '🥉'];

            let rows = data.resultats.map((r, i) => `
                <tr>
                    <td>${medals[i] ?? (i + 1)}</td>
                    <td><strong>${escHtml(r.nom)}</strong></td>
                    <td>${r.nb_votes}</td>
                    <td>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width:${r.pourcentage}%"></div>
                        </div>
                    </td>
                    <td>${r.pourcentage} %</td>
                </tr>`).join('');

            container.innerHTML = `
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Candidat</th>
                            <th>Votes</th>
                            <th>Progression</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
                <p class="total-info">Total votes exprimés : <strong>${data.total}</strong></p>`;

        } catch {
            container.innerHTML = '<p style="color:var(--danger)">Erreur réseau.</p>';
        }
    }

    // ─── Sécurité XSS ────────────────────────────────────────────────────────────

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // ─── Init ─────────────────────────────────────────────────────────────────────

    loadCandidats();
</script>
</body>
</html>
