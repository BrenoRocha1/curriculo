<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breno Rocha | Estudante FIAP em busca de Estágio</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #e2e8f0;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
        }

        .navbar-brand {
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #c084fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-link {
            color: #cbd5e1 !important;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #c084fc !important;
        }

        .hero-section {
            padding: 4rem 0;
            text-align: center;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #c084fc);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .badge-busca {
            background: #8b5cf6;
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-fiap {
            background: #10b981;
            padding: 0.3rem 1rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .card-custom {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(139, 92, 246, 0.2);
            border-radius: 1rem;
            transition: 0.3s;
            height: 100%;
        }

        .card-custom:hover {
            transform: translateY(-3px);
            border-color: #8b5cf6;
        }

        .skill-tag {
            background: rgba(139, 92, 246, 0.2);
            border: 1px solid #8b5cf6;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
            margin: 0.2rem;
        }

        .project-badge {
            background: #2d2a5e;
            padding: 0.2rem 0.6rem;
            border-radius: 15px;
            font-size: 0.7rem;
            display: inline-block;
            margin: 0.2rem;
        }

        .btn-estagio {
            background: #8b5cf6;
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-estagio:hover {
            background: #7c3aed;
            transform: translateY(-2px);
            color: white;
        }

        .btn-outline {
            border: 2px solid #8b5cf6;
            color: #c084fc;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-outline:hover {
            background: #8b5cf6;
            color: white;
        }

        .btn-wpp {
            border: 2px solid #25D366;
            color: #25D366;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-wpp:hover {
            background: #25D366;
            color: white;
        }

        .section-title {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #8b5cf6;
            padding-left: 1rem;
        }

        .timeline-item {
            border-left: 2px solid #8b5cf6;
            padding-left: 1.2rem;
            margin-bottom: 1.5rem;
        }

        footer {
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Breno Rocha</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projetos">Projetos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#habilidades">Habilidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        <!-- Hero Section -->
        <section id="home" class="hero-section">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <span class="badge-busca mb-3 d-inline-block">🔍 EM BUSCA DE ESTÁGIO</span>
                    <h1 class="hero-title">Breno Rocha</h1>
                    <p class="lead mb-3">Estudante de Análise e Desenvolvimento de Sistemas | <strong class="text-success">FIAP</strong></p>
                    <p class="mb-3">PHP • Laravel • Bootstrap | Formado SENAC (2023) | Cursando FIAP (2026-2028)</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="#contato" class="btn-estagio"><i class="fas fa-paper-plane me-2"></i>Quero uma oportunidade</a>
                        <a href="#projetos" class="btn-outline"><i class="fas fa-code me-2"></i>Meus projetos</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sobre -->
        <section id="sobre" class="mb-5">
            <h2 class="section-title"><i class="fas fa-user me-2"></i>Sobre mim</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card-custom p-4">
                        <p>👋 Olá! Me chamo Breno, atualmente curso <strong>Análise e Desenvolvimento de Sistemas na FIAP</strong> (previsão de conclusão em 2028) e sou formado em Desenvolvimento de Sistemas pelo SENAC (2022-2023).</p>
                        <p class="mt-2">💡 Tenho conhecimentos em <strong>PHP, Laravel, Bootstrap e MySQL</strong>, e já desenvolvi projetos práticos durante meu curso técnico e como freelancer. Estou em busca do meu primeiro estágio para aplicar meus conhecimentos, aprender na prática e contribuir com uma equipe de tecnologia.</p>
                        <p class="mt-2 mb-0">🎯 Sou dedicado, curioso e estou sempre estudando. Meu objetivo é evoluir como desenvolvedor e construir uma carreira sólida na área de tecnologia.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projetos -->
        <section id="projetos" class="mb-5">
            <h2 class="section-title"><i class="fas fa-laptop-code me-2"></i>Meus Projetos</h2>
            <div class="row g-4">
                <!-- Totem Pizzaria Castro -->
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom p-4">
                        <i class="fas fa-pizza-slice fs-1 mb-3" style="color: #c084fc;"></i>
                        <h3 class="h5">Totem Pizzaria Castro</h3>
                        <p class="small text-secondary">Projeto freelancer • 2026</p>
                        <p>Sistema de autoatendimento para pizzaria. Desenvolvido em PHP/Laravel com Bootstrap, permitindo pedidos via totem touch.</p>
                        <div>
                            <span class="project-badge">PHP</span>
                            <span class="project-badge">Laravel</span>
                            <span class="project-badge">Bootstrap</span>
                            <span class="project-badge">MySQL</span>
                        </div>
                    </div>
                </div>

                <!-- Totem Blackpet -->
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom p-4">
                        <i class="fas fa-paw fs-1 mb-3" style="color: #c084fc;"></i>
                        <h3 class="h5">Totem Blackpet</h3>
                        <p class="small text-secondary">Projeto freelancer • 2026</p>
                        <p>Totem de autoatendimento para petshop. Agendamento de banho e tosa com confirmação via WhatsApp.</p>
                        <div>
                            <span class="project-badge">PHP</span>
                            <span class="project-badge">Laravel</span>
                            <span class="project-badge">Bootstrap</span>
                            <span class="project-badge">API WhatsApp</span>
                        </div>
                    </div>
                </div>

                <!-- TCC SENAC -->
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom p-4">
                        <i class="fas fa-graduation-cap fs-1 mb-3" style="color: #c084fc;"></i>
                        <h3 class="h5">Site Pizzaria - TCC</h3>
                        <p class="small text-secondary">Trabalho de Conclusão • SENAC 2023</p>
                        <p>Site completo para pizzaria com cardápio online e sistema de pedidos. Desenvolvido em PHP puro como projeto final do curso técnico.</p>
                        <div>
                            <span class="project-badge">PHP</span>
                            <span class="project-badge">MySQL</span>
                            <span class="project-badge">Bootstrap</span>
                            <span class="project-badge">JavaScript</span>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-center mt-4 small text-secondary">* Projetos desenvolvidos durante meus estudos, curso técnico e trabalhos freelance</p>
        </section>

        <!-- Formação -->
        <section class="mb-5">
            <h2 class="section-title"><i class="fas fa-graduation-cap me-2"></i>Formação Acadêmica</h2>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card-custom p-4">
                        <div class="timeline-item">
                            <h3 class="h5 mb-1">🎓 Análise e Desenvolvimento de Sistemas</h3>
                            <p class="mb-0"><strong class="text-success">FIAP</strong> • 2026 - 2028 (cursando)</p>
                            <p class="small text-secondary mt-1">Previsão de conclusão: 2028</p>
                        </div>

                        <div class="timeline-item">
                            <h3 class="h5 mb-1">📘 Técnico em Desenvolvimento de Sistemas</h3>
                            <p class="mb-0"><strong>SENAC</strong> • 2022 - 2023</p>
                            <p class="small text-secondary mt-1">TCC: Site para pizzaria desenvolvido em PHP com sistema de pedidos online</p>
                        </div>

                        <hr class="bg-secondary my-3">
                        <p class="mb-0 small">📌 <strong>Atualmente:</strong> Cursando na FIAP, me aprofundando em Laravel, boas práticas de desenvolvimento e me preparando para entrar no mercado de tecnologia.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Habilidades -->
        <section id="habilidades" class="mb-5">
            <h2 class="section-title"><i class="fas fa-cogs me-2"></i>Habilidades</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card-custom p-4">
                        <h3 class="h6 mb-3">🌐 Front-end</h3>
                        <div>
                            <span class="skill-tag">HTML5</span>
                            <span class="skill-tag">CSS3</span>
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">Bootstrap 5</span>
                            <span class="skill-tag">Responsividade</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom p-4">
                        <h3 class="h6 mb-3">⚙️ Back-end</h3>
                        <div>
                            <span class="skill-tag">PHP</span>
                            <span class="skill-tag">Laravel</span>
                            <span class="skill-tag">MySQL</span>
                            <span class="skill-tag">Eloquent ORM</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom p-4">
                        <h3 class="h6 mb-3">🛠️ Ferramentas</h3>
                        <div>
                            <span class="skill-tag">Git/GitHub</span>
                            <span class="skill-tag">VS Code</span>
                            <span class="skill-tag">XAMPP</span>
                            <span class="skill-tag">Composer</span>
                            <span class="skill-tag">Postman</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-custom p-4">
                        <h3 class="h6 mb-3">💪 Perfil</h3>
                        <div>
                            <span class="skill-tag">Aprendizagem rápida</span>
                            <span class="skill-tag">Comprometimento</span>
                            <span class="skill-tag">Trabalho em equipe</span>
                            <span class="skill-tag">Proatividade</span>
                            <span class="skill-tag">Comunicação</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contato - foco no estágio -->
        <section id="contato" class="mb-5">
            <h2 class="section-title"><i class="fas fa-envelope me-2"></i>Vamos conversar?</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card-custom p-4 text-center">
                        <p class="fs-5 mb-3">📢 Disponível para oportunidades de estágio!</p>
                        <p class="mb-4">Estou aberto a conversar sobre vagas, processos seletivos ou qualquer oportunidade de aprendizado. Se você tem uma vaga ou conhece alguém que esteja contratando, me chama:</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="mailto:brenohenrique91901@gmail.com" class="btn-estagio">
                                <i class="fas fa-envelope me-2"></i>brenohenrique91901@gmail.com
                            </a>
                            <a href="https://wa.me/5511979707145?text=Olá%20Breno,%20vim%20pelo%20seu%20site%20e%20tenho%20uma%20oportunidade%20de%20estágio!"
                                class="btn-wpp"
                                target="_blank">
                                <i class="fab fa-whatsapp me-2"></i>(11) 97970-7145
                            </a>
                        </div>
                        <p class="mt-4 mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>São Paulo, SP • Disponível para remoto / híbrido / presencial
                        </p>
                        <p class="mt-2 small text-secondary">📅 Previsão de formatura: 2028 | Disponibilidade para início imediato</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p class="mb-0">Breno Rocha • Estudante de ADS na FIAP • Em busca de estágio</p>
            <p class="small mt-2 opacity-50">PHP • Laravel • Bootstrap | SENAC (2023) | FIAP (2026-2028)</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>