<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <title>CV | Esau Rafael García Cruz</title>

    <style>
        :root {
            --primary-color: #0056b3; /* Azul*/
            --secondary-color: #4CAF50; /* Verde*/
        }

        /* Estilo para el contenedor de datos personales */
        .sidebar-card {
            border: 2px solid var(--primary-color) !important;
        }

        /* Colorear títulos y elementos principales */
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        /* Estilo para las barras de progreso */
        .progress-bar {
            background-color: var(--secondary-color) !important;
            transition: width 1.5s ease-in-out;
        }

        /* Estilo para las pestañas activas */
        .nav-tabs .nav-link.active {
            color: white !important;
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

	.text-justify {
        text-align: justify !important;
    	}
    </style>
</head>
<body class="bg-light">

    <div class="container my-5">
        
        <header class="text-center p-3 mb-4 border-0 shadow-sm bg-white rounded">
            <h1 class="display-5 text-primary">Esau Rafael García Cruz</h1>
            <p class="lead text-secondary">Ingeniero en Telecomunicaciones, Sistemas y Electrónica / Técnico en Mantenimiento de Sistemas de Microcomputo</p>
        </header>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-lg p-3 mb-4 bg-white rounded text-center sidebar-card">
                    
                    <img id="user-photo" src="https://i.imgur.com/T5fggRl.jpeg" class="rounded-circle mx-auto d-block border border-4 border-primary" alt="Foto de Perfil de Esau Rafael García Cruz" width="150" height="150" style="object-fit: cover;">
                    
                    <h2 class="mt-3 fs-4 text-primary">Esau Rafael García Cruz</h2>
                    <p class="text-muted small">Ingeniero / Técnico</p>
                    <hr>

                    <h5>Contacto</h5>
                    <p class="mb-1"><i class="bi bi-phone-fill me-2"></i> <strong>5537659003</strong></p>
                    <p class="mb-1"><i class="bi bi-envelope-fill me-2"></i> garciacruzesaurafael@gmail.com</p>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i> Cuautitlán, México</p>
                    
                  <div class="d-grid mt-3"> <a href="mailto:garciacruzesaurafael@gmail.com" class="btn btn-primary btn-sm mb-2"> <i class="bi bi-envelope-fill me-2"></i> Enviar Correo
    </a>
    <a href="https://wa.me/525537659003" target="_blank" class="btn btn-success btn-sm">
        <i class="bi bi-whatsapp me-2"></i> Enviar WhatsApp
    </a>
</div>
                </div>
            </div>

            <div class="col-md-8">
                
             <ul class="nav nav-tabs mb-4" id="cvTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="perfil-tab" data-bs-toggle="tab" data-bs-target="#perfil" type="button" role="tab" aria-controls="perfil" aria-selected="true"><i class="bi bi-person-circle me-1"></i> Perfil</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="experiencia-tab" data-bs-toggle="tab" data-bs-target="#experiencia" type="button" role="tab" aria-controls="experiencia" aria-selected="false"><i class="bi bi-briefcase-fill me-1"></i> Experiencia</button>
    </li>
    <li class="nav-item" role="presentation">
    <button class="nav-link" id="educacion-tab" data-bs-toggle="tab" data-bs-target="#educacion" type="button" role="tab" aria-controls="educacion" aria-selected="false"><i class="bi bi-book-fill me-1"></i> Educación</button>
</li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="habilidades-tab" data-bs-toggle="tab" data-bs-target="#habilidades" type="button" role="tab" aria-controls="habilidades" aria-selected="false"><i class="bi bi-tools me-1"></i> Habilidades</button>
    </li>
</ul>

                <div class="tab-content" id="cvTabsContent">
                    
                    <div class="tab-pane fade show active" id="perfil" role="tabpanel" aria-labelledby="perfil-tab">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h4 class="card-title text-primary">Resumen Profesional</h4>
                                <p class="text-justify"> Ingeniero en formación y Técnico en <strong>Mantenimiento de Sistemas de Microcomputo</strong>. Poseo experiencia práctica en reparación de equipos (computadoras de escritorio, laptops, impresoras), liderazgo de áreas administrativas y apoyo en coordinación académica, incluyendo la elaboración de documentación técnica. Busco aplicar conocimientos sólidos en programación (<strong>C++</strong>), bases de datos (<strong>SQL</strong>) y simulación (<strong>Proteus</strong>) en un entorno profesional. </p>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="experiencia" role="tabpanel" aria-labelledby="experiencia-tab">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h4 class="card-title text-primary">Experiencia Laboral y Servicio Social</h4>
                                <ul class="list-group list-group-flush">
                                <li class="list-group-item">
   				<h5 class="mb-1">Servicio Social en Coordinación de ITSE</h5>
    				<strong>Facultad de Estudios Superiores Cuautitlán</strong> (Abril 2025 - Actual)
    				<ul class="mt-1 small text-muted">
        			<li>Apoyé en actividades de la coordinación.</li>
       				<li>Elaboré un manual de apoyo a estudiantes para la materia de Amplificación de Señales.</li>
    				</ul>
				</li>
			    <li class="list-group-item">
    				<h5 class="mb-1">Técnico en Mantenimiento de Sistemas de Microcomputo</h5>
    				<strong>Unidad de Rehabilitación e Integración Social del DIF Cuautitlán</strong> (Mayo 2019 - Agosto 2019)
   				<ul class="mt-1 small text-muted">
        			<li>Reparé y rescaté computadoras que se creían inservibles.</li>
        			<li>Ofrecí mentoría en adquisición de equipo.</li>
        			<li>Lideré el área de archivo.</li>
				<li>Creé una base de datos para la organización de archivos historicos.</li>
        			<li>Apoyé con gestiones internas de la clínica.</li>
    				</ul>
				</li>                                  
  				</ul>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="educacion" role="tabpanel" aria-labelledby="educacion-tab">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h4 class="card-title text-primary">Formación Académica</h4>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Ingeniero en Telecomunicaciones, Sistemas y Electrónica</strong><br>
                                        UNAM. Facultad de Estudios Superiores Cuautitlán (2021 - 2025)
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Técnico en Mantenimiento de Sistemas de Microcómputo</strong><br>
                                        UNAM. Colegio de Ciencias y Humanidades Naucalpan (2019)
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="habilidades" role="tabpanel" aria-labelledby="habilidades-tab">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h4 class="card-title text-primary">Habilidades Técnicas y Software</h4>
                                
                                <p class="mb-1">Proteus <span class="badge bg-secondary float-end">90%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div></div>
                                
                                <p class="mb-1">C++ <span class="badge bg-secondary float-end">85%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div></div>
                                
                                <p class="mb-1">SQL Server <span class="badge bg-secondary float-end">75%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div></div>

                                <p class="mb-1">MPLAB <span class="badge bg-secondary float-end">65%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div></div>

                                <p class="mb-1">HTML <span class="badge bg-secondary float-end">50%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div></div>

 <p class="mb-1">Empleamiento de Circuitos <span class="badge bg-secondary float-end">80%</span></p>
                                <div class="progress mb-3"><div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div> </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>