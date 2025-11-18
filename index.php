<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLOCK | Registro de Horarios</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
            animation: fadeIn 0.6s ease;
        }

        .header img {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        .header h1 {
            color: #667eea;
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 3px;
        }

        .header h2 {
            color: #764ba2;
            font-size: 1.3em;
            font-weight: 500;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 40px;
            color: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
            animation: slideUp 0.6s ease;
        }

        .welcome-card h3 {
            font-size: 1.8em;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-card p {
            line-height: 1.8;
            font-size: 1.05em;
            margin-bottom: 20px;
        }

        .welcome-card ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 30px;
        }

        .welcome-card ul li {
            padding: 12px 0;
            padding-left: 30px;
            position: relative;
            font-size: 1.05em;
        }

        .welcome-card ul li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #4ade80;
            font-weight: bold;
            font-size: 1.2em;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: inline-block;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            background: #f0f0f0;
        }

        .section-title {
            text-align: center;
            color: white;
            font-size: 2em;
            margin: 50px 0 30px;
            font-weight: 700;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .section-title i {
            margin-right: 10px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .step-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            animation: fadeIn 0.6s ease;
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .step-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 1.1em;
        }

        .step-content {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .step-icon {
            flex-shrink: 0;
        }

        .step-icon img {
            width: 80px;
            height: 80px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        .step-text {
            color: #555;
            line-height: 1.6;
            font-size: 0.95em;
        }

        .accordion {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }

        .accordion-item {
            border-bottom: 1px solid #e5e7eb;
        }

        .accordion-item:last-child {
            border-bottom: none;
        }

        .accordion-button {
            width: 100%;
            padding: 20px 25px;
            background: white;
            border: none;
            text-align: left;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .accordion-button:hover {
            background: #f9fafb;
        }

        .accordion-button i {
            font-size: 1.3em;
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #f9fafb;
        }

        .accordion-content.active {
            max-height: 5000px;
        }

        .accordion-inner {
            padding: 25px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }

        .info-card h4 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .info-card-content {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .info-card-content img {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
        }

        .info-card-content p {
            color: #555;
            line-height: 1.6;
            font-size: 0.95em;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .alert-danger {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
            border-left: 4px solid #059669;
        }

        .text-danger {
            color: #dc2626;
            font-weight: 600;
        }

        .text-primary {
            color: #667eea;
            font-weight: 600;
        }

        .image-comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }

        .comparison-item {
            text-align: center;
        }

        .comparison-item img {
            width: 100%;
            max-width: 300px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .footer {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            color: #667eea;
            font-weight: 600;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: 50px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }

            .steps-grid {
                grid-template-columns: 1fr;
            }

            .image-comparison {
                grid-template-columns: 1fr;
            }

            .welcome-card {
                padding: 25px;
            }

            .step-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-fingerprint" style="font-size: 80px; color: #667eea;"></i>
            <h1>C L O C K</h1>
            <h2>Registro de Horarios DOCENTE</h2>
        </div>

        <div class="welcome-card">
            <h3><i class="fas fa-users"></i> Estimados docentes</h3>
            <p>Para mejorar el servicio y garantizar nuestra labor, el personal de todas las áreas validará su asistencia en un reloj biométrico, a fin de agilizar tareas administrativas y automatizar la información. A continuación, se le pedirá completar este formulario con los siguientes datos para tal efecto:</p>
            <ul>
                <li>Datos de contactos.</li>
                <li>Carreras o cargos en el que se desempeña.</li>
                <li>Materias a su cargo.</li>
                <li>Días y horarios de las mismas.</li>
            </ul>
            <div style="text-align: center;">
                <button class="btn-primary" onclick="window.location.href='login.php'">
                    <i class="fas fa-sign-in-alt"></i> Ingresar
                </button>
            </div>
        </div>

        <h2 class="section-title">
            <i class="fas fa-bell"></i> PARA TENER EN CUENTA
        </h2>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-header">Paso N° 1: Completar Formulario</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-clipboard-list" style="font-size: 80px; color: #667eea;"></i>
                    </div>
                    <div class="step-text">
                        Debe completar este formulario con sus datos de contacto, como también las materias a su cargo y los horarios de las mismas, es importante que corrobore toda la información ingresada antes de guardar, ya que en base a las mismas, se tomarán los registros de su asistencia en el reloj.
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-header">Paso N° 2: Solicitar registro de huella en reloj</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-hand-pointer" style="font-size: 80px; color: #764ba2;"></i>
                    </div>
                    <div class="step-text">
                        Si es un docente o personal nuevo, debe solicitar su alta y enrolamiento de huella en el reloj biométrico al Whatsapp 3777-506467, en caso de haber sido registrado anteriormente, no es necesario volver a hacerlo.
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-header">Paso N° 3: Registrar Entrada y Salida por materia o función</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-clock" style="font-size: 80px; color: #667eea;"></i>
                    </div>
                    <div class="step-text">
                        Para un óptimo desempeño en el registro de asistencias, debe marcar Entrada y Salida por cada materia o función que desempeñe, de no hacerlo así, el reporte de asistencias informará dicha omisión.
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">
            <i class="fas fa-book"></i> MODO DE USO Y PREGUNTAS FRECUENTES
        </h2>

        <div class="accordion">
            <div class="accordion-item">
                <button class="accordion-button" onclick="toggleAccordion(this)">
                    <i class="fas fa-info-circle"></i>
                    <span>Tener en cuenta al fichar</span>
                </button>
                <div class="accordion-content">
                    <div class="accordion-inner">
                        <div class="info-card">
                            <h4>¿Tengo que fichar por cada vez que entro y salgo a una materia?</h4>
                            <div class="info-card-content">
                                <i class="fas fa-calendar-check" style="font-size: 60px; color: #667eea;"></i>
                                <p>Si bien es una tarea que no estamos acostumbrados a realizar, desde ahora debemos acostumbrarnos, ya que el sistema de asistencias está configurado para detectar nuestros registros de <span class="text-danger">Entrada y Salida.</span></p>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4>¿Cuánto tiempo tengo para marcar el ingreso y egreso?</h4>
                            <div class="info-card-content">
                                <i class="fas fa-hourglass-half" style="font-size: 60px; color: #764ba2;"></i>
                                <p>Para que el sistema reporte correctamente el ingreso, debo fichar mi entrada <span class="text-danger">15 minutos antes</span> de mi actividad y/o no mas de los <span class="text-danger">20 minutos después de mi salida.</span> Como en toda actividad laboral, el <span class="text-danger">tiempo de tolerancia es de 10 minutos,</span> para llegadas tardías sin lugar a retiros anticipados de sus clases u otras funciones, si eso sucede, el reporte emitirá un informe de omisión, aunque haya fichado. Por tal motivo, se ruega respetar esos parámetros de tiempos.</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4>¿Qué pasa si no registró su entrada o salida?</h4>
                            <div class="info-card-content">
                                <i class="fas fa-exclamation-triangle" style="font-size: 60px; color: #dc2626;"></i>
                                <p>Si olvida registrar la Entrada o Salida, el sistema arrojará en su reporte la omisión del mismo, pero si esto sucede en ambas instancias, se asumirá como <span class="text-danger">Ausente</span> en esa materia, por tal motivo es fundamental hacerlo, de esa manera evitamos inconvenientes innecesarios.</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4>¿Qué pasa si no me toma la huella o demoro mucho en hacerlo?</h4>
                            <div class="info-card-content">
                                <i class="fas fa-fingerprint" style="font-size: 60px; color: #667eea;"></i>
                                <div>
                                    <p>En ocasiones suele suceder que el reloj demora considerablemente en leer nuestras huellas, para evitar el inconveniente se sugiere tener la mano libre de cremas, grasa, líquidos u otros componentes que dificulten la lectura del sensor biométrico.</p>
                                    <div class="alert alert-danger">
                                        <i class="fas fa-snowflake"></i>
                                        <span><strong>Días de frio:</strong> "Calentar el dedo enrolado para generar circulación en los capilares".</span>
                                    </div>
                                    <p>Aunque suene un poco gracioso, el sistema de biometría necesita de una buena circulación sanguínea en los capilares de nuestros dedos, de no ser así, posiblemente no se emita acción alguna o bien genere error de lectura, una buena técnica es <span class="text-primary">sacudir la mano,</span> haciendo que la sangre fluya mejor hacia esa extremidad.</p>
                                </div>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4>¡Hice todo lo anterior, pero sigo con inconvenientes al fichar!</h4>
                            <div class="info-card-content">
                                <i class="fas fa-user-cog" style="font-size: 60px; color: #764ba2;"></i>
                                <p>En aisladas ocasiones, algunas personas tienen sus huellas poco definidas a causa de productos químicos u otros factores de salud, y por ello, el dispositivo no logra leerlas. Para esos casos particulares se solicitará autorización a los directivos para generar un código de acceso manual mediante un pin en el tablero del reloj. Tenga en cuenta que cualquiera de los dedos de una mano puede ser registrado si existiera este inconveniente.</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <h4>Justificación de inasistencias</h4>
                            <div class="info-card-content">
                                <i class="fas fa-file-alt" style="font-size: 60px; color: #667eea;"></i>
                                <p>Para justificar su inasistencias a clases, u otra actividad, el proceso es el mismo de siempre según las resoluciones y o disposiciones vigentes, pero llegado al caso de que exista algún suceso particular que impida registrar el ingreso o egreso a sus funciones <span class="text-danger">(Corte de luz, actividades fuera de la institución, aula sin alumnos, etc.), debe completar una planilla de novedades</span> que estará a su disposición en preceptoria, la cual será retirada los días viernes a última hora.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" onclick="toggleAccordion(this)">
                    <i class="fas fa-hand-point-up"></i>
                    <span>Como marcar en el reloj</span>
                </button>
                <div class="accordion-content">
                    <div class="accordion-inner">
                        <p style="margin-bottom: 20px; color: #555; line-height: 1.6;">Para registrar las huellas correctamente se debe de apoyar toda la superficie dactilar del dedo sobre el lector, de la forma más centrada posible. Además, las fichadas también deberán seguir estas indicaciones para su correcta identificación.</p>
                        
                        <div class="alert alert-danger">
                           <img src="img/dedoc2.png"></i>
                            <strong>Forma incorrecta de fichar</strong>
                        </div>
                        <div style="text-align: center; margin: 20px 0;">
                           
                            <p style="color: #dc2626; font-weight: 600; margin-top: 10px;">Dedo inclinado o parcialmente apoyado</p>
                        </div>

                        <div class="alert alert-success">
                          <img src="img/dedoc3.png"></i>
                            <strong>Forma correcta de fichar</strong>
                        </div>
                        <div style="text-align: center; margin: 20px 0;">
                            
                            <p style="color: #059669; font-weight: 600; margin-top: 10px;">Dedo completamente apoyado y centrado</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-button" onclick="toggleAccordion(this)">
                    <i class="fas fa-question-circle"></i>
                    <span>Consultas varias</span>
                </button>
                <div class="accordion-content">
                    <div class="accordion-inner">
                        <p style="color: #555; line-height: 1.6;">En caso de consultas o cualquier inconveniente asociado a registros de entradas y salida comuníquese al whatsapp 3777 - 506467. Próximamente se habilitara un acceso web para su control personal de registros.</p>
                        <button class="btn-primary" onclick="window.location.href='Instructivo.html'">Instructivo</button>                    
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <i class="fas fa-fingerprint" style="font-size: 24px; margin-bottom: 10px;"></i>
            <div>C L O C K | RELOJ BIOMÉTRICO</div>
            <div style="margin-top: 10px;">
                <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                Consultas al Whatsapp: 3777 - 506467
            </div>
        </div>
    </div>

    <script>
        function toggleAccordion(button) {
            const content = button.nextElementSibling;
            const allContents = document.querySelectorAll('.accordion-content');
            const allButtons = document.querySelectorAll('.accordion-button');
            
            allContents.forEach(item => {
                if (item !== content) {
                    item.classList.remove('active');
                }
            });
            
            content.classList.toggle('active');
        }
    </script>
</body>
</html>