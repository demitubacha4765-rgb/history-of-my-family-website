
    <title>Mizzle - Technology and Corporate Bootstrap Theme</title>


    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">

    <script>
        const storedTheme = localStorage.getItem('theme')

        const getPreferredTheme = () => {
            if (storedTheme) {
                return storedTheme
            }
            return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
        }

        const setTheme = function(theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        setTheme(getPreferredTheme())

        window.addEventListener('DOMContentLoaded', () => {
            var el = document.querySelector('.theme-icon-active');
            if (el != 'undefined' && el != null) {
                const showActiveTheme = theme => {
                    const activeThemeIcon = document.querySelector('.theme-icon-active use')
                    const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
                    const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

                    document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
                        element.classList.remove('active')
                    })

                    btnToActive.classList.add('active')
                    activeThemeIcon.setAttribute('href', svgOfActiveBtn)
                }

                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (storedTheme !== 'light' || storedTheme !== 'dark') {
                        setTheme(getPreferredTheme())
                    }
                })

                showActiveTheme(getPreferredTheme())

                document.querySelectorAll('[data-bs-theme-value]')
                    .forEach(toggle => {
                        toggle.addEventListener('click', () => {
                            const theme = toggle.getAttribute('data-bs-theme-value')
                            localStorage.setItem('theme', theme)
                            setTheme(theme)
                            showActiveTheme(theme)
                        })
                    })

            }
        })
    </script>
    </head>
    <style>
        <style>
    /* Basic reset */
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }
    
    body {
        color: #222;
        line-height: 1.6;
    }
    
    main {
        width: 90%;
        max-width: 1200px;
        margin: auto;
        padding: 40px 0;
    }
    /* HERO SECTION */
    /* ---- HERO LAYOUT ---- */
    /* Logo box (B) */
    
    .logo {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #007bff, #00c6ff);
        color: #fff;
        border-radius: 10px;
        font-size: 22px;
        font-weight: 700;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 12px;
        box-shadow: 0 4px 12px rgba(0, 140, 255, 0.35);
    }
    /* Brand text */
    
    .brand div:first-child {
        font-size: 18px;
        font-weight: 700;
        color: #111;
    }
    /* --- Center the navbar items --- */
    
    .navbar-nav {
        margin: 0 auto !important;
        /* center horizontally */
        display: flex;
        justify-content: center;
        gap: 30px;
        /* spacing between menu items */
    }
    /* Make nav links clean and modern */
    
    .navbar-nav .nav-link {
        font-size: 16px;
        font-weight: 600;
        padding: 10px 15px;
    }
    /* Active and hover effect */
    
    .nav-link:hover,
    .nav-link.active {
        color: #0d6efd !important;
        /* fresh blue */
    }
    /* Keep dropdown aligned */
    
    .dropdown-menu {
        margin-top: 15px;
        border-radius: 10px;
        padding: 15px;
    }
    /* Fix container spacing so menu stays centered */
    
    .navbar .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .brand div:last-child {
        font-size: 12px;
        color: #666;
        margin-top: 2px;
        letter-spacing: 0.5px;
    }
    /* Hover effect on whole brand */
    
    .navbar-brand:hover .logo {
        transform: translateY(-3px);
        transition: 0.3s ease;
        box-shadow: 0 6px 18px rgba(0, 140, 255, 0.5);
    }
    
    .navbar-collapse collapse {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    
    .navbar-brand {
        text-decoration: none;
        display: flex;
        align-items: center;
    }
    
    .hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 60px 0;
        gap: 50px;
    }
    
    .hero-content {
        max-width: 550px;
    }
    
    .hero h1 {
        font-size: 3rem;
        line-height: 1.2;
        font-weight: 800;
    }
    
    .eyebrow {
        color: #007bff;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }
    
    .lead {
        margin: 20px 0 30px;
        font-size: 18px;
        color: #444;
    }
    /* ---- BUTTONS ---- */
    
    .btn-row {
        display: flex;
        gap: 1.2rem;
    }
    
    .btn {
        padding: 12px 26px;
        border-radius: 8px;
        font-size: 16px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s ease;
    }
    /* Primary button */
    
    .btn.primary {
        background: linear-gradient(90deg, #007bff, #00c6ff);
        color: #fff;
        box-shadow: 0 5px 15px rgba(0, 140, 255, 0.3);
    }
    
    .btn.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(0, 140, 255, 0.45);
    }
    /* Secondary button */
    
    .btn.secondary {
        background: #fff;
        color: #007bff;
        border: 2px solid #007bff;
    }
    
    .btn.secondary:hover {
        background: #007bff;
        color: #fff;
        transform: translateY(-3px);
    }
    /* ---- IMAGE SIDE ---- */
    
    .hero-img {
        max-width: 100%;
        border-radius: 12px;
    }
    
    .visual-card {
        position: relative;
        z-index: 2;
    }
    
    .visual-glow {
        position: absolute;
        width: 180px;
        height: 180px;
        background: rgba(0, 140, 255, 0.4);
        border-radius: 50%;
        filter: blur(70px);
        top: 20%;
        left: 50%;
        z-index: 1;
    }
    
    .navbar-toggler {
        padding: 0.5rem;
        font-size: 1rem;
        /* yookaan size isa barbaadde */
        border: none;
        background: none;
    }
    /* Yoo spans (“bars” icon) fayyadamte: */
    
    .navbar-toggler .navbar-toggler-animation span {
        display: block;
        width: 24px;
        height: 2px;
        background-color: #333;
        /* color icon */
        margin: 4px 0;
        border-radius: 2px;
        transition: all 0.3s ease;
    }
    /* Title below hero */
    
    .family-title {
        text-align: center;
        margin: 30px 0;
        font-size: 1rem;
        color: #555;
    }
    /* ---- SERVICES ---- */
    
    .services {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 40px;
    }
    
    .bacha {
        font-size: 3rem;
        font-family: Georgia, 'Times New Roman', Times, serif;
        line-height: 1.2;
        font-weight: 800;
        color: #007bff;
    }
    
    .services .card {
        padding: 25px;
        border-radius: 12px;
        background: #f8f9fa;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
        transition: 0.3s ease;
    }
    
    .services .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }
    
    .services .card h3 {
        font-size: 22px;
        margin-bottom: 10px;
    }
    
    .services .card p {
        color: #555;
    }
    /* RESPONSIVE */
    
    @media(max-width: 900px) {
        .hero {
            flex-direction: column;
            text-align: center;
        }
        .btn-row .btn {
            margin-bottom: 10px;
        }
    }
    
    .hero-visual {
        height: 320px;
        border-radius: 10px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, rgba(124, 58, 237, 0.12), rgba(6, 182, 212, 0.08));
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* Dropdown on hover (desktop only) */
    
    @media (min-width: 992px) {
        .dropdown-hover .dropdown-menu {
            display: block;
            visibility: hidden;
            opacity: 0;
            transform: translateY(10px);
            transition: 0.25s ease;
        }
        .dropdown-hover .dropdown:hover>.dropdown-menu,
        .dropdown-hover .dropdown-menu:hover {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }
        /* Dropdown submenu */
        .dropend:hover>.dropdown-menu {
            display: block;
            margin-left: 0.1rem;
        }
    }
    /* Sticky header smooth shadow */
    
    .header-sticky {
        position: sticky;
        top: 0;
        z-index: 999;
        backdrop-filter: blur(8px);
        transition: box-shadow 0.3s ease;
    }
    
    .header-sticky.scrolled {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }
    
    .social {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }
    
    .social a {
        width: 40px;
        height: 40px;
        background: #ffffff22;
        /* light transparent white */
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        color: #fff;
        text-decoration: none;
        backdrop-filter: blur(5px);
        transition: 0.3s ease;
    }
    
    .social a:hover {
        background: #222;
        /* blue hover */
        color: #222;
        transform: translateY(-15px);
        /* small lift effect */
    }
     .container {
                max-width: 1100px;
                margin: 40px auto;
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                align-items: start;
                padding: 0 20px;
            }
            
            h1 {
                font-size: 80px;
                font-weight: 800;
                margin-bottom: 12px;
                color:#007bff;
            }
            
            p {
                color: var(--subtext);
                line-height: 1.6;
                margin-bottom: 15px;
            }
            
            .buttons {
                margin: 25px 0;
            }
            
            .buttons button {
                padding: 10px 20px;
                border-radius: var(--radius);
                border: none;
                cursor: pointer;
                margin-right: 10px;
                font-weight: 600;
            }
            
            .btn-primary {
                background: var(--primary);
                color: white;
            }
            
            .btn-light {
                background: #334155;
                color: var(--text);
            }
            
            .form-card {
                padding-left: 100px;
                margin-top: 50px;
            }
            
            form {
                width: 600px;
                max-width: 100%;
                height: 700px;
                margin: auto;
                padding: 25px;
                background: var(--card);
                border-radius: 14px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
                font-family: Arial, sans-serif;
            }
            
            .form-row {
                box-sizing: border-box;
                display: flex;
                gap: 20px;
                margin-bottom: 20px;
            }
            
            .form-row div {
                box-sizing: border-box;
                border-radius: 8px;
                padding: 12px;
                border: 1px solid #ccc;
                gap: 20px;
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            
            label {
                font-weight: 600;
                margin-bottom: 6px;
            }
            
            input,
            select {
                width: 100%;
                box-sizing: border-box;
                border-radius: 8px;
                padding: 12px;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 15px;
            }
            
            .btn-row {
                display: flex;
                justify-content: flex-end;
                gap: 15px;
                margin-top: 20px;
            }
            
            .btn {
                padding: 12px 22px;
                border-radius: 8px;
                border: none;
                cursor: pointer;
                font-size: 15px;
                font-weight: 600;
                color: white;
            }
            
            .update-btn {
                background: #0077ff;
            }
            
            .delete-btn {
                background: #ff3b3b;
            }
            /* Responsive */
            
            @media (max-width: 600px) {
                .form-row {
                    flex-direction: column;
                }
            }
            
            label {
                font-size: 14px;
                color: var(--subtext);
            }
            
            input,
            textarea {
                width: 100%;
                margin-top: 5px;
                margin-bottom: 20px;
                padding: 12px;
                border-radius: var(--radius);
                border: 1px solid #475569;
                background: var(--bg);
                color: var(--text);
            }
            
            input::placeholder,
            textarea::placeholder {
                color: #64748b;
            }
            
            textarea {
                resize: vertical;
                height: 110px;
            }
            
            .submit-btn {
                width: 100%;
                padding: 12px;
                background: var(--primary);
                color: white;
                border: none;
                border-radius: var(--radius);
                font-weight: 600;
                font-size: 16px;
                cursor: pointer;
            }
            
            .profile {
                margin-top: 30px;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .profile img {
                width: 55px;
                height: 55px;
                border-radius: 50%;
                border: 2px solid var(--primary);
            }
            
            .profile h4 {
                margin-bottom: 4px;
            }
            
            @media(max-width:850px) {
                .container {
                    grid-template-columns: 1fr;
                }
                .nav-links {
                    display: none;
                    position: absolute;
                    right: 20px;
                    top: 75px;
                    flex-direction: column;
                    background: var(--card);
                    padding: 20px;
                    border-radius: var(--radius);
                    gap: 15px;
                }
                .nav-links.show {
                    display: flex;
                }
                .menu-toggle {
                    display: flex;
                }
            }
            
            .submit-btn {
                width: 100%;
                padding: 12px;
                background: linear-gradient(135deg, var(--accent1), var(--accent2));
                background: #007bff;
                border: none;
                border-radius: 10px;
                font-weight: 600;
                font-size: 16px;
                cursor: pointer;
                transition: opacity 0.3s ease, transform 0.3s ease;
            }
            
            .msg-box {
                margin-top: 18px;
                padding: 14px;
                border-radius: 10px;
                background: #1e293b;
                color: #38bdf8;
                font-weight: 600;
                border-left: 5px solid #3b82f6;
            }
            
            .submit-btn:hover {
                opacity: 0.85;
                transform: translateY(-2px);
            }
    
    
</style>

    </style>
    <body>
           <!-- Header START -->
    <header class="header-absolute header-sticky">
        <!-- Nav START -->
        <nav class="navbar navbar-expand-xl">
            <div class="container">
                <!-- Logo START -->
                <a class="navbar-brand" href="index.html">
                    <!-- Logo START -->
                    <a class="navbar-brand" href="Home.html">
                        <div class="brand" style="display:flex; align-items:center;">
                            <div class="logo">B</div>
                            <div>
                                <div style="font-weight:700;">Bacha Mijana</div>
                                <div style="font-size:12px;color:var(--muted);margin-top:2px;">Design • Build • Launch</div>
                            </div>
                        </div>
                    </a>
                    <!-- Logo END -->
                </a>
                <!-- Logo END -->

                <!-- Main navbar START -->
                <div class="navbar-collapse collapse" id="navbarCollapse">
                    <ul class="navbar-nav navbar-nav-scroll dropdown-hover ms-auto">

                        <!-- Nav item -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" href="#" data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Home</a>
                            <div class="dropdown-menu dropdown-menu-size-lg p-3">
                                <div class="row pt-2">
                                    <!-- Image and button -->
                                    <div class="col-sm-6">
                                        <ul class="list-unstyled">
                                            <li> <a class="dropdown-item" href="index.html">Classic Default</a> </li>
                                            <li> <a class="dropdown-item" href="index-creative-agency.html">Creative Agency</a> </li>
                                            <li> <a class="dropdown-item" href="index-digital-agency.html">Digital Agency</a> </li>

                                        </ul>
                                    </div>

                                    <!-- CTA -->
                                    <div class="col-12">
                                        <hr class="mt-2">
                                        <!-- Divider -->
                                        <div class="d-sm-flex justify-content-between align-items-center px-2">
                                            <div class="me-3 mb-2 mb-sm-0">
                                                <h6 class="mb-2 mb-sm-0">Ready to get started?</h6>
                                                <small class="mb-0">Take your documents to the next level with Mizzle</small>
                                            </div>
                                            <a href="#" class="btn btn-sm btn-primary">Get in touch</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Nav item -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">Pages</a>
                            <ul class="dropdown-menu">
                                <!-- Dropdown submenu -->
                                <li class="dropdown dropend">
                                    <a class="nav-link dropdown-link dropdown-toggle" data-bs-toggle="dropdown" href="#">About the family</a>
                                    <ul class="dropdown-menu" data-bs-popper="none">
                                        <li> <a class="dropdown-item" href="about-v1.html">About Wakshum Bacha</a></li>
                                        <li> <a class="dropdown-item" href="about-v2.html">About Itenesh Bacha</a></li>
                                        <li> <a class="dropdown-item" href="about-v3.html">About Abara Bacha</a></li>
                                        <li> <a class="dropdown-item" href="team.html">About Maste Bacha</a></li>
                                        <li> <a class="dropdown-item" href="services-v1.html">About Nuguse Bacha</a></li>
                                        <li> <a class="dropdown-item" href="services-v2.html">About Damitu Bacha</a></li>
                                        <li> <a class="dropdown-item" href="service-single.html"> About dasale Bacha</a></li>
                                        <li> <a class="dropdown-item" href="customer-stories.html">About Ayantu Bacha </a></li>
                                        <li> <a class="dropdown-item" href="customer-story-single.html">About Dani'el Bacha</a></li>
                                        <li> <a class="dropdown-item" href="customer-story-single.html">About Bacha</a></li>

                                    </ul>
                                </li>

                        </li>
                        </ul>
                        </li>
                        <!-- Nav item -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">Gallery</a>
                            <ul class="dropdown-menu">
                                <!-- Dropdown submenu -->
                                <li class="dropdown dropend">
                                    <a class="nav-link dropdown-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Img of family</a>
                                    <ul class="dropdown-menu" data-bs-popper="none">
                                        <li> <a class="dropdown-item" href="about-v1.html">Img Wakshum Bacha</a></li>
                                        <li> <a class="dropdown-item" href="about-v2.html">Img Itenesh Bacha</a></li>
                                        <li> <a class="dropdown-item" href="about-v3.html">Img Abara Bacha</a></li>
                                        <li> <a class="dropdown-item" href="team.html">Img Maste Bacha</a></li>
                                        <li> <a class="dropdown-item" href="services-v1.html">Img Nuguse Bacha</a></li>
                                        <li> <a class="dropdown-item" href="services-v2.html">Img Damitu Bacha</a></li>
                                        <li> <a class="dropdown-item" href="service-single.html"> About dasale Bacha</a></li>
                                        <li> <a class="dropdown-item" href="customer-stories.html">Img Ayantu Bacha </a></li>
                                        <li> <a class="dropdown-item" href="customer-story-single.html">Img Dani'el Bacha</a></li>
                                        <li> <a class="dropdown-item" href="customer-story-single.html">Img Bacha</a></li>

                                    </ul>
                                </li>

                        </li>
                        </ul>
                        </li>

                        <!-- Nav item -->
                        <li class="nav-item"> <a class="nav-link" href="contact.html">services</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="contact.php">Contact us</a> </li>
                    </ul>
                </div>
                <!-- Main navbar END -->

                <!-- Buttons -->
                <ul class="nav align-items-center dropdown-hover ms-2">
                    <!-- Dark mode option START -->
                    <li class="nav-item dropdown dropdown-animation">
                        <button class="btn btn-link text-warning mb-0 px-2 lh-1" id="bs-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" data-bs-display="static">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"  class="bi bi-circle-half theme-icon-active fill-mode fa-fw" viewBox="0 0 16 16">
						<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
						<use href="#"></use>
					</svg>
					</button>

                        <ul class="dropdown-menu min-w-auto dropdown-menu-lg-end" aria-labelledby="bs-theme">
                            <li class="mb-1">
                                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light">
								<svg width="16" height="16" fill="currentColor" class="bi bi-brightness-high-fill fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
									<use href="#"></use>
								</svg>Light
							</button>
                            </li>
                            <li class="mb-1">
                                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars-fill fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
									<path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
									<use href="#"></use>
								</svg>Dark
							</button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
									<use href="#"></use>
								</svg>Auto
							</button>
                            </li>
                        </ul>
                    </li>
                    <!-- Dark mode option END -->

                    <!-- Buy now button -->
                    <li class="nav-item d-none d-sm-block ms-2">
                        <button class="btn btn-sm btn-dark mb-0">Buy now!</button>
                    </li>

                    <!-- Responsive navbar toggler -->
                    <li class="nav-item">
                        <button class="navbar-toggler ms-sm-3 p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-animation">
							<span></span>
							<span></span>
							<span></span>
						</span>
					</button>
                    </li>
                </ul>

            </div>
        </nav>
        <!-- Nav END -->
    </header>
    <!-- Header END -->

    <div>
    <div class="container">
            <!-- LEFT INFO -->
            <div>
                <h1>Contact us</h1>
                <p>Use the form to tell us about your project. We will reach out to discuss how we can help you.</p>
                <div class="buttons">
                    <button class="btn-primary">Get started</button>
                    <button class="btn-light">Book a call</button>
                </div>
                <p>We are blessed to have met this team and will do everything we can to make them our first choice.</p>
                <div class="profile">
                    <img src="https://i.pravatar.cc/100?img=12">
                    <div>
                        <h4>Bacha T.</h4>
                        <p style="color:var(--subtext); font-size:14px;">Co-owner • @BMF</p>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <form method="POST" action="contact.php">

                    <!-- Row 1 -->
                    <div class="form-row">
                        <div>
                            <label>First Name</label>
                            <input type="text" name="first_name" placeholder="Enter first name" required>
                        </div>

                        <div>
                            <label>Last Name</label>
                            <input type="text" name="last_name" placeholder="Enter last name" required>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="form-row">
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" placeholder="Enter email" required>
                        </div>

                        <div>
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Enter password" required>
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="form-row">
                        <div>
                            <label>Phone Number</label>
                            <input type="text" name="phone" placeholder="Enter phone number" required>
                        </div>

                        <div>
                            <label>Gender</label>
                            <select name="gender" required>
                                 <option value="">-- Select Gender --</option>
                                 <option>Male</option>
                                 <option>Female</option>
                            </select>
                        </div>
                        <div>
                            <label>The date of birth</label>
                            <input type="text" name="dob" placeholder="Enter date of birth" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div>
                            <label>Address</label>
                            <input type="text" name="address" placeholder="Enter address" required>
                        </div>

                        <div>
                            <label>Job</label>
                            <input type="text" name="job" placeholder="Enter job" required>
                        </div>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div> 
</div>
      
</head>
