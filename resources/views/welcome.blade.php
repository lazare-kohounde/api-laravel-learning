<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <title>BANCO MUNDIAL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600;700&display=swap');

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            background: #fafbfc;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #181d2f;
            font-size: 16px;
            box-sizing: border-box;
        }

        body {
            width: 100vw;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            background: #fafbfc;
        }

        .container {
            min-width: 100vw;
            max-width: 100vw;
            min-height: 100vh;
            background: #fff;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            padding: 16px 0 12px 0;
            background: #fff;
            border-bottom: 1px solid #f2f3f7;
            justify-content: center;
        }

        .banco-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-square {
            width: 20px;
            height: 20px;
            border-radius: 4px 0 4px 0;
            display: inline-block;
            position: relative;
        }

        .logo-square::after {
            content: "";
            display: block;
            position: absolute;
            right: 2px;
            bottom: 4px;
            width: 7px;
            height: 2.5px;
            background: #16236c;
            border-radius: 1.2px;
            transform: rotate(-25deg);
        }

        .banco-text {
            font-weight: 700;
            color: #16236c;
            letter-spacing: 0.03em;
            font-size: 1.35rem;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Form styles */
        form {
            margin: 15px 7vw;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-bottom: 30px;
            flex: 1;
        }

        label {
            display: block;
            font-weight: 700;
            color: #16236c;
            margin-bottom: 5px;
            font-size: 1rem;
        }

        input[type=text],
        input[type=number],
        input[type=email],
        select[type=email]:focus{
            width: 100%;
            padding: 9px 12px;
            font-size: 1rem;
            border: 1.5px solid #ccc;
            border-radius: 8px;
            font-family: 'Segoe UI', Arial, sans-serif;
            box-sizing: border-box;
            transition: border-color 0.21s;
        }

        .select {
            width: 100%;
            padding: 9px 12px;
            font-size: 1rem;
            border: 1.5px solid #ccc;
            border-radius: 8px;
            font-family: 'Segoe UI', Arial, sans-serif;
            box-sizing: border-box;
            transition: border-color 0.21s;
        }

        input[type=text]:focus,
        input[type=number]:focus,
        input[type=email]:focus,
        select[type=email]:focus {
            outline: none;
            border-color: #3469a3;
            box-shadow: 0 0 4px #9bb9f0;
        }

        .group-inline {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .group-inline>div {
            flex: 1;
        }

        button.submit-btn {
            background: #ffe25a;
            border: none;
            padding: 14px 0;
            font-weight: 700;
            color: #18215b;
            font-size: 1.1rem;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 1px 1px #f8f8c7;
            transition: background 0.18s;
            width: 100%;
            margin-top: 8px;
        }

        button.submit-btn:hover {
            background: #ffda33;
        }

        /* Confirmation view - hidden by default */
        .confirmation {
            display: none;
            flex-direction: column;
            align-items: center;
            width: 100vw;
            flex: 1;
        }

        .confirmation.active {
            display: flex;
        }

        .top-section {
            margin-top: 18px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .circle-check {
            background: #eaf7ea;
            width: 69px;
            height: 69px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .circle-check svg {
            color: #49b555;
            font-size: 2.2rem;
            width: 38px;
            height: 38px;
        }

        .transfer-title {
            font-size: 1.32rem;
            font-weight: 700;
            color: #18215b;
            margin: 0 0 4px 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: block;
            letter-spacing: 0.01em;
        }

        .comprobante {
            color: #5c5e6c;
            font-size: 0.98rem;
            margin-bottom: 10px;
            font-weight: 400;
        }

        .alert-info {
            display: flex;
            align-items: flex-start;
            background: #f2f8fe;
            color: #3469a3;
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 1.02em;
            width: 88vw;
            max-width: 380px;
            box-sizing: border-box;
            margin-bottom: 15px;
            gap: 7px;
        }

        .alert-icon {
            margin-right: 6px;
            background: #e2ecfa;
            color: #396cb0;
            font-weight: 700;
            font-family: 'Segoe UI', Arial, sans-serif;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            text-align: center;
            line-height: 25px;
            flex-shrink: 0;
            font-size: 1.1rem;
            display: inline-block;
        }

        .details-section {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 13px 0 #f0f3fd;
            margin: 0 2vw 20px 2vw;
            width: 93vw;
            max-width: 410px;
            padding: 21px 15px 8px 15px;
            box-sizing: border-box;
            font-size: 1.01rem;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .row.section {
            margin-top: 14px;
            font-size: 0.97em;
            font-weight: 600;
            color: #1b358a;
            margin-bottom: 2px;
        }

        .label {
            color: #34354e;
            font-size: 1.08em;
            font-weight: 600;
        }

        .value {
            font-weight: 700;
            color: #1b358a;
            font-size: 1.09em;
        }

        .label-sub,
        .value-sub {
            font-size: 1em;
            color: #333c52;
            font-weight: 400;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .label-small,
        .value-small {
            font-size: 0.97em;
            color: #8a94b5;
            font-weight: 400;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .label-sub {
            min-width: 40%;
            color: #5a6176;
        }

        .value-sub {
            text-align: right;
            max-width: 60%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-yellow {
            width: 92vw;
            max-width: 390px;
            margin: 15px 0 10px 0;
            font-size: 1.06rem;
            color: #18215b;
            text-align: center;
            font-weight: 700;
            background: #ffe25a;
            border: none;
            border-radius: 10px;
            padding: 14px 0;
            box-shadow: 0 1px 1px #f8f8c7;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.16s;
        }

        .btn-yellow:active,
        .btn-yellow:hover {
            background: #ffdf38;
        }

        .btn-yellow svg {
            vertical-align: middle;
            width: 21px;
            height: 21px;
            color: #18215b;
        }

        .links-section {
            text-align: center;
            margin: 0 0 9px 0;
        }

        .saldo-link {
            color: #2557b6;
            text-decoration: none;
            font-size: 1.04em;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 2px;
        }

        .saldo-link:after {
            content: '▼';
            font-size: 0.8em;
            margin-left: 6px;
            color: #8a94b5;
            vertical-align: middle;
        }

        .more-link-section {
            text-align: center;
            font-size: 1.01em;
            color: #2557b6;
            margin-bottom: 15px;
            margin-top: 3px;
        }

        .more-link {
            text-decoration: none;
            color: #2557b6;
        }

        .footer-nav {
            position: fixed;
            left: 0;
            bottom: 0;
            background: #f5f7f9;
            border-top: 1.5px solid #f2f3f7;
            display: flex;
            width: 100vw;
            justify-content: space-around;
            padding: 6px 0 5px 0;
            z-index: 10;
        }

        .footer-nav .nav-item {
            flex: 1;
            text-align: center;
            color: #b2b2c1;
            font-size: 1.03em;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1px;
            padding: 5px 0 2px 0;
            transition: color 0.15s;
        }

        .footer-nav .nav-item.active {
            color: #18215b;
            font-weight: 700;
        }

        .footer-nav .nav-ico {
            font-size: 1.36em;
            margin-bottom: 2px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="banco-logo">

                <span class="logo-square"><i class="fa-solid fa-globe"></i></span>

                <span class="banco-text">BANCO MUNDIAL</span>
            </div>
        </div>

        <!-- Form -->
        <form id="transferForm">Correo electrónico destino:
            <label for="amount">Monto ($):</label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" required>

            <label for="fee">Costo de transacción ($):</label>
            <input type="number" id="fee" name="fee" step="0.01" min="0" value="0.36" required>

            <label for="iva">IVA ($):</label>
            <input type="number" id="iva" name="iva" step="0.01" min="0" value="0.04" required>

            <label for="date">Fecha:</label>
            <input type="text" id="date" name="date" value="28 nov. 2022" required>

            <div class="group-inline">
                <div>
                    <label for="originName">Cuenta origen - Nombre:</label>
                    <input type="text" id="originName" name="originName" required>
                </div>
                <div>
                    <label for="originAccount">Número de cuenta:</label>
                    <input type="text" id="originAccount" name="originAccount" placeholder="******7191" required>
                </div>
            </div>

            <div class="group-inline">
                <div>
                    <label for="destName">Cuenta destino - Nombre:</label>
                    <input type="text" id="destName" name="destName" required>
                </div>
                <div>
                    <label for="destAccount">Número de cuenta:</label>
                    <input type="text" id="destAccount" name="destAccount" placeholder="******1370" required>
                </div>
            </div>

            <label for="bank">Banco destino:</label>
            <input type="text" id="bank" name="bank" value="Banco Mundial" required>

            <label for="email">Correo electrónico destino:</label>
            <select class="select" id="email" name="email">
                <option value="">-- Selecciona un correo --</option>
                <option value="user1@example.com">user1@example.com</option>
                <option value="user2@example.com">user2@example.com</option>
                <option value="user3@example.com">user3@example.com</option>
                <option value="user4@example.com">user4@example.com</option>
                <option value="user5@example.com">user5@example.com</option>
                <option value="user6@example.com">user6@example.com</option>
                <option value="user7@example.com">user7@example.com</option>
                <option value="user8@example.com">user8@example.com</option>
                <option value="user9@example.com">user9@example.com</option>
                <option value="user10@example.com">user10@example.com</option>
            </select>


            <button type="submit" class="submit-btn">Enviar transferencia</button>
        </form><br><br>

        <!-- Confirmation view -->
        <div id="confirmation" class="confirmation" aria-live="polite">
            <div class="top-section">
                <div class="circle-check" aria-label="Transferencia enviada correctamente">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="11" fill="none" opacity="0" />
                        <path d="M7 13l3 3.2 6-7.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="transfer-title">¡TBANCO MUNDIAL!</span>
                <div class="comprobante">Comprobante: <span id="comprobanteNumber">107424334</span></div>
                <div class="alert-info">
                    <span class="alert-icon">i</span>
                    Esta transferencia se refleja instantáneamente en tus movimientos.
                </div>
            </div>
            <div class="details-section">
                <div class="row">
                    <span class="label">Monto</span>
                    <span class="value" id="showAmount">$ 200.00</span>
                </div>
                <div class="row">
                    <span class="label-small">Costo de transacción</span>
                    <span class="value-small" id="showFee">$ 0.36</span>
                </div>
                <div class="row">
                    <span class="label-small">IVA</span>
                    <span class="value-small" id="showIva">$ 0.04</span>
                </div>
                <div class="row">
                    <span class="label-small">Fecha</span>
                    <span class="value-small" id="showDate">28 nov. 2022</span>
                </div>
                <div class="row section">Cuenta origen</div>
                <div class="row">
                    <span class="label-sub">Nombre</span>
                    <span class="value-sub" id="showOriginName">Vera Moreira Jimmy S...</span>
                </div>
                <div class="row">
                    <span class="label-sub">Número de cuenta</span>
                    <span class="value-sub" id="showOriginAccount">******7191</span>
                </div>
                <div class="row section">Cuenta destino</div>
                <div class="row">
                    <span class="label-sub">Nombre</span>
                    <span class="value-sub" id="showDestName">Vera Moreira Jimmy Se...</span>
                </div>
                <div class="row">
                    <span class="label-sub">Número de cuenta</span>
                    <span class="value-sub" id="showDestAccount">******1370</span>
                </div>
                <div class="row">
                    <span class="label-sub">Banco</span>
                    <span class="value-sub" id="showBank">Banco Solidario</span>
                </div>
                <div class="row">
                    <span class="label-sub">Correo electrónico</span>
                    <span class="value-sub" id="showEmail">No registrado</span>
                </div>
            </div>
            <button class="btn-yellow" id="shareBtn" type="button" aria-label="Compartir comprobante">
                Compartir comprobante
                <svg fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <circle cx="18" cy="5" r="2.5" />
                    <circle cx="6" cy="12" r="2.5" />
                    <circle cx="18" cy="19" r="2.5" />
                    <path d="M8.6 13.5l6.8 4.1" stroke-linecap="round" />
                    <path d="M15.4 6.5l-6.8 4.2" stroke-linecap="round" />
                </svg>
            </button>
            <div class="links-section">
                <a class="saldo-link" href="#">Ver tu saldo actual</a>
            </div>
            <div class="more-link-section">
                <a class="more-link" href="#">Realizar otra transacción</a>
            </div>
        </div>

        <!-- Footer -->
        <nav class="footer-nav" aria-label="Navegación principal">
            <a class="nav-item active" href="#" tabindex="0">
                <span class="nav-ico" aria-hidden="true">🏠</span>
                Inicio
            </a>
            <a class="nav-item" href="#" tabindex="0">
                <span class="nav-ico" aria-hidden="true">📋</span>
                Mis productos
            </a>
            <a class="nav-item" href="#" tabindex="0">
                <span class="nav-ico" aria-hidden="true">❓</span>
                Ayuda
            </a>
            <a class="nav-item" href="#" tabindex="0">
                <span class="nav-ico" aria-hidden="true">👤</span>
                Mi perfil
            </a>
        </nav>
    </div>

    <script>
        // Utilitaire pour tronquer noms longs à max n caractères avec "..."
        function truncateText(text, maxLen) {
            if (text.length <= maxLen) return text;
            return text.slice(0, maxLen) + '...';
        }

        document.getElementById('transferForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Récupérer valeurs
            const amount = parseFloat(this.amount.value).toFixed(2);
            const fee = parseFloat(this.fee.value).toFixed(2);
            const iva = parseFloat(this.iva.value).toFixed(2);
            const date = this.date.value;
            const originName = this.originName.value;
            const originAccount = this.originAccount.value;
            const destName = this.destName.value;
            const destAccount = this.destAccount.value;
            const bank = this.bank.value;
            const email = this.email.value.trim() === '' ? 'No registrado' : this.email.value;

            // Mettre à jour les éléments de confirmation
            document.getElementById('showAmount').textContent = `$ ${amount}`;
            document.getElementById('showFee').textContent = `$ ${fee}`;
            document.getElementById('showIva').textContent = `$ ${iva}`;
            document.getElementById('showDate').textContent = date;
            document.getElementById('showOriginName').textContent = truncateText(originName, 21);
            document.getElementById('showOriginAccount').textContent = originAccount;
            document.getElementById('showDestName').textContent = truncateText(destName, 21);
            document.getElementById('showDestAccount').textContent = destAccount;
            document.getElementById('showBank').textContent = bank;
            document.getElementById('showEmail').textContent = email;

            // Générer un numéro de comprobante aléatoire à 9 chiffres
            document.getElementById('comprobanteNumber').textContent = Math.floor(100000000 + Math.random() * 900000000);

            // Cacher formulaire, afficher confirmation
            this.style.display = 'none';
            document.getElementById('confirmation').classList.add('active');

            // Scroll top
            window.scrollTo(0, 0);
        });

        // Gérer bouton partage (juste une alerte ici, tu peux adapter)
        document.getElementById('shareBtn').addEventListener('click', function() {
            alert('Funcionalidad de compartir comprobante aún no implementada.');
        });
    </script>
</body>

</html>