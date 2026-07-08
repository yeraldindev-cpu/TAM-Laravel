@extends('layouts.app')

@section('title', 'Términos y Condiciones')

@push('styles')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Roboto:wght@300;400;500&display=swap">
<link rel="stylesheet" href="{{ asset('assets/css/pages/terms.css') }}?v={{ @filemtime(public_path('assets/css/pages/terms.css')) }}">
@endpush

@section('content')
<div class="terms-page">
    <div class="doc-header">
        <div class="brand">TAM — Tienda de Tecnología y Accesorios Modernos</div>
        <h1 id="inicio">Términos y Condiciones de Uso, Política de Privacidad y Tratamiento de Datos Personales</h1>
        <div class="meta">Vigente desde enero de 2026 · Cali, Valle del Cauca, Colombia</div>
    </div>

    <nav class="toc" aria-label="Índice del documento">
        <h2>Índice</h2>
        <ol>
            <li><a href="#art1">1. Aceptación de los Términos</a></li>
            <li><a href="#art2">2. Responsable del Tratamiento</a></li>
            <li><a href="#art3">3. Datos Personales que Recopilamos</a></li>
            <li><a href="#art4">4. Finalidades del Tratamiento</a></li>
            <li><a href="#art5">5. Base Legal del Tratamiento</a></li>
            <li><a href="#art6">6. Transferencia y Transmisión de Datos</a></li>
            <li><a href="#art7">7. Tiempo de Conservación</a></li>
            <li><a href="#art8">8. Derechos del Titular</a></li>
            <li><a href="#art9">9. Seguridad de la Información</a></li>
            <li><a href="#art10">10. Cookies y Tecnologías de Seguimiento</a></li>
            <li><a href="#art11">11. Menores de Edad</a></li>
            <li><a href="#art12">12. Propiedad Intelectual</a></li>
            <li><a href="#art13">13. Uso Aceptable de la Plataforma</a></li>
            <li><a href="#art14">14. Limitación de Responsabilidad</a></li>
            <li><a href="#art15">15. Modificaciones a esta Política</a></li>
            <li><a href="#art16">16. Ley Aplicable y Jurisdicción</a></li>
            <li><a href="#art17">17. Contacto y Canal de Atención</a></li>
        </ol>
    </nav>

    <div class="doc-body">
        <div class="intro-box">
            En TAM valoramos y protegemos la privacidad de nuestros usuarios. Este documento establece los términos y condiciones de uso de la plataforma y explica qué datos recopilamos, con qué finalidad, cómo los protegemos y cuáles son sus derechos, en cumplimiento de la <strong>Ley 1581 de 2012</strong>, el <strong>Decreto 1377 de 2013</strong>, la <strong>Ley 1480 de 2011 (Estatuto del Consumidor)</strong> y demás normas colombianas aplicables.
        </div>

        <div class="section" id="art1">
            <div class="section-number">Artículo 1</div>
            <h2>Aceptación de los Términos</h2>
            <p>El acceso y uso de la plataforma TAM implica la aceptación plena de estos Términos y Condiciones y de la presente Política de Privacidad. Si el usuario no está de acuerdo con alguno de los puntos aquí descritos, debe abstenerse de utilizar el sitio web, la aplicación móvil y demás servicios ofrecidos por TAM.</p>
            <p>El uso continuado de la plataforma constituye una manifestación de consentimiento informado respecto al tratamiento de datos personales descrito en este documento.</p>
        </div>

        <div class="section" id="art2">
            <div class="section-number">Artículo 2</div>
            <h2>Responsable del Tratamiento</h2>
            <p>El responsable del tratamiento de datos personales es <strong>TAM – Tienda de Tecnología y Accesorios Modernos</strong>, con domicilio en la ciudad de Cali, Valle del Cauca, Colombia.</p>
            <p>Para cualquier consulta o ejercicio de derechos puede contactarnos a través de los canales indicados al final de este documento.</p>
        </div>

        <div class="section" id="art3">
            <div class="section-number">Artículo 3</div>
            <h2>Datos Personales que Recopilamos</h2>
            <p>Según la interacción del usuario con nuestra plataforma, podemos recopilar las siguientes categorías de datos:</p>
            <ul>
                <li><strong>Datos de identificación:</strong> nombre completo, número de documento de identidad, fecha de nacimiento.</li>
                <li><strong>Datos de contacto:</strong> correo electrónico, número de teléfono, dirección de domicilio o entrega.</li>
                <li><strong>Datos de acceso:</strong> nombre de usuario, contraseña (almacenada de forma cifrada), historial de sesiones.</li>
                <li><strong>Datos de transacción:</strong> historial de compras, productos consultados, artículos en carrito y comparador.</li>
                <li><strong>Datos de pago:</strong> tipo de método de pago, últimos cuatro dígitos de tarjeta (nunca almacenamos el número completo), titular y fecha de vencimiento.</li>
                <li><strong>Datos de navegación:</strong> dirección IP, tipo de dispositivo, navegador, páginas visitadas y tiempo de sesión.</li>
            </ul>
            <div class="highlight-box">
                TAM <strong>no recopila</strong> datos sensibles como origen racial o étnico, filiación política, creencias religiosas, datos de salud ni orientación sexual.
            </div>
        </div>

        <div class="section" id="art4">
            <div class="section-number">Artículo 4</div>
            <h2>Finalidades del Tratamiento</h2>
            <p>Los datos personales recopilados serán utilizados para las siguientes finalidades:</p>
            <ul>
                <li>Crear y gestionar la cuenta del usuario en la plataforma.</li>
                <li>Procesar, confirmar y entregar los pedidos realizados.</li>
                <li>Gestionar pagos, facturación y devoluciones.</li>
                <li>Brindar soporte técnico y atención al cliente.</li>
                <li>Enviar notificaciones transaccionales (confirmaciones de compra, cambios de estado de pedido).</li>
                <li>Enviar comunicaciones comerciales y promocionales, únicamente si el usuario ha dado su consentimiento expreso.</li>
                <li>Mejorar la experiencia de navegación y personalizar el contenido mostrado.</li>
                <li>Cumplir con obligaciones legales, contables y fiscales.</li>
                <li>Prevenir fraudes y garantizar la seguridad de la plataforma.</li>
                <li>Realizar análisis estadísticos internos sobre el comportamiento de uso del sitio.</li>
            </ul>
        </div>

        <div class="section" id="art5">
            <div class="section-number">Artículo 5</div>
            <h2>Base Legal del Tratamiento</h2>
            <p>El tratamiento de sus datos personales se fundamenta en alguna de las siguientes bases legales:</p>
            <ul>
                <li><strong>Consentimiento:</strong> otorgado de forma libre, previa, expresa e informada al registrarse o marcar la casilla de aceptación.</li>
                <li><strong>Ejecución de un contrato:</strong> cuando el tratamiento es necesario para gestionar su compra o prestar el servicio solicitado.</li>
                <li><strong>Obligación legal:</strong> cuando la ley exige conservar o reportar determinados datos (ej. facturación electrónica).</li>
                <li><strong>Interés legítimo:</strong> para fines de seguridad, prevención de fraude y mejora del servicio, siempre que no prevalezca sobre sus derechos.</li>
            </ul>
        </div>

        <div class="section" id="art6">
            <div class="section-number">Artículo 6</div>
            <h2>Transferencia y Transmisión de Datos</h2>
            <p>TAM podrá compartir sus datos personales con terceros únicamente en los siguientes casos:</p>
            <ul>
                <li><strong>Operadores logísticos:</strong> para gestionar la entrega de los pedidos (nombre, dirección y teléfono de contacto).</li>
                <li><strong>Pasarelas de pago:</strong> para procesar transacciones de forma segura. Estos proveedores cuentan con sus propias políticas de seguridad certificadas.</li>
                <li><strong>Proveedores de servicios tecnológicos:</strong> hosting, correo electrónico, analítica web, que actúan como encargados del tratamiento bajo acuerdo de confidencialidad.</li>
                <li><strong>Autoridades competentes:</strong> cuando exista obligación legal o requerimiento judicial.</li>
            </ul>
            <p>TAM <strong>no vende, alquila ni comercializa</strong> sus datos personales a terceros con fines propios.</p>
        </div>

        <div class="section" id="art7">
            <div class="section-number">Artículo 7</div>
            <h2>Tiempo de Conservación</h2>
            <p>Los datos personales serán conservados durante el tiempo necesario para cumplir con las finalidades descritas y, en todo caso, por el período mínimo exigido por la legislación colombiana aplicable:</p>
            <ul>
                <li>Datos de cuenta activa: mientras el usuario mantenga su cuenta registrada.</li>
                <li>Datos de transacciones: mínimo 5 años conforme a obligaciones contables y fiscales.</li>
                <li>Datos de navegación: máximo 24 meses desde su recopilación.</li>
            </ul>
            <p>Una vez cumplido el plazo, los datos serán eliminados o anonimizados de forma segura.</p>
        </div>

        <div class="section" id="art8">
            <div class="section-number">Artículo 8</div>
            <h2>Derechos del Titular</h2>
            <p>De conformidad con la Ley 1581 de 2012, usted tiene derecho a:</p>
            <div class="rights-grid">
                <div class="right-item">
                    <strong>Conocer</strong>
                    <span>Acceder gratuitamente a sus datos personales que están siendo tratados.</span>
                </div>
                <div class="right-item">
                    <strong>Actualizar</strong>
                    <span>Solicitar la corrección de datos inexactos, incompletos o desactualizados.</span>
                </div>
                <div class="right-item">
                    <strong>Suprimir</strong>
                    <span>Solicitar la eliminación de sus datos cuando no exista obligación legal de conservarlos.</span>
                </div>
                <div class="right-item">
                    <strong>Revocar</strong>
                    <span>Retirar el consentimiento otorgado en cualquier momento, sin efecto retroactivo.</span>
                </div>
                <div class="right-item">
                    <strong>Oponerse</strong>
                    <span>Oponerse al tratamiento de sus datos para finalidades de comunicaciones comerciales.</span>
                </div>
                <div class="right-item">
                    <strong>Reclamar</strong>
                    <span>Presentar quejas ante la Superintendencia de Industria y Comercio (SIC).</span>
                </div>
            </div>
            <p class="section-note">Para ejercer cualquiera de estos derechos, escríbanos a <strong>soporte@tam.com.co</strong> indicando su nombre, documento de identidad y la solicitud específica. Responderemos en un plazo máximo de <strong>10 días hábiles</strong>.</p>
        </div>

        <div class="section" id="art9">
            <div class="section-number">Artículo 9</div>
            <h2>Seguridad de la Información</h2>
            <p>TAM implementa medidas técnicas, administrativas y organizativas para proteger sus datos personales contra acceso no autorizado, pérdida, alteración o divulgación indebida, entre ellas:</p>
            <ul>
                <li>Transmisión de datos cifrada mediante protocolo HTTPS/TLS.</li>
                <li>Almacenamiento de contraseñas con algoritmos de hashing seguros.</li>
                <li>Acceso restringido a los datos según roles y perfiles de usuario interno.</li>
                <li>Revisiones periódicas de seguridad de la plataforma.</li>
            </ul>
            <p>No obstante, ningún sistema es 100% infalible. En caso de una brecha de seguridad que afecte sus datos, TAM le notificará en el menor tiempo posible conforme a la normativa aplicable.</p>
        </div>

        <div class="section" id="art10">
            <div class="section-number">Artículo 10</div>
            <h2>Cookies y Tecnologías de Seguimiento</h2>
            <p>TAM utiliza cookies y tecnologías similares para mejorar la experiencia de navegación, recordar preferencias y analizar el uso de la plataforma. Las cookies utilizadas son:</p>
            <ul>
                <li><strong>Cookies esenciales:</strong> necesarias para el funcionamiento del sitio (sesión, carrito de compras). No pueden desactivarse.</li>
                <li><strong>Cookies analíticas:</strong> nos permiten entender cómo se usa el sitio para mejorarlo. Pueden desactivarse desde la configuración del navegador.</li>
                <li><strong>Cookies de preferencias:</strong> recuerdan sus configuraciones y opciones. Opcionales.</li>
            </ul>
            <p>Puede gestionar o eliminar las cookies desde la configuración de su navegador. Desactivar cookies esenciales puede afectar el funcionamiento del sitio.</p>
        </div>

        <div class="section" id="art11">
            <div class="section-number">Artículo 11</div>
            <h2>Menores de Edad</h2>
            <p>Los servicios de TAM están dirigidos a personas mayores de 18 años. No recopilamos intencionalmente datos personales de menores de edad. Si detectamos que un menor ha proporcionado datos sin consentimiento parental, procederemos a eliminarlos de inmediato.</p>
            <p>Si usted es padre, madre o tutor y cree que su hijo ha registrado datos en nuestra plataforma, contáctenos a soporte@tam.com.co.</p>
        </div>

        <div class="section" id="art12">
            <div class="section-number">Artículo 12</div>
            <h2>Propiedad Intelectual</h2>
            <p>Todos los contenidos de la plataforma TAM (textos, imágenes, logotipos, diseño, código fuente, marcas y demás elementos) son de propiedad de TAM o de sus respectivos titulares y están protegidos por las normas de propiedad intelectual e industrial vigentes en Colombia.</p>
            <p>Queda prohibida la reproducción, distribución o explotación total o parcial de estos contenidos sin autorización previa y expresa de TAM, salvo para uso personal y no comercial dentro de la propia plataforma.</p>
        </div>

        <div class="section" id="art13">
            <div class="section-number">Artículo 13</div>
            <h2>Uso Aceptable de la Plataforma</h2>
            <p>El usuario se compromete a utilizar la plataforma de forma lícita, absteniéndose de:</p>
            <ul>
                <li>Suministrar información falsa, inexacta o de terceros sin autorización.</li>
                <li>Utilizar la plataforma con fines fraudulentos o para vulnerar derechos de terceros.</li>
                <li>Intentar acceder sin autorización a sistemas, cuentas o datos de otros usuarios.</li>
                <li>Introducir virus, malware o código malicioso que afecte el funcionamiento del sitio.</li>
                <li>Realizar prácticas de scraping, ingeniería inversa o explotación automatizada no autorizada del sitio.</li>
            </ul>
            <p>El incumplimiento de estas condiciones podrá implicar la suspensión o cancelación de la cuenta del usuario, sin perjuicio de las acciones legales a que haya lugar.</p>
        </div>

        <div class="section" id="art14">
            <div class="section-number">Artículo 14</div>
            <h2>Limitación de Responsabilidad</h2>
            <p>TAM realiza esfuerzos razonables para garantizar la disponibilidad, exactitud y seguridad de la plataforma; sin embargo, no garantiza la operación ininterrumpida del servicio y no será responsable por fallas técnicas, interrupciones temporales o causas de fuerza mayor ajenas a su control.</p>
            <p>TAM no será responsable por el uso indebido que el usuario haga de la plataforma ni por daños derivados de información suministrada de forma inexacta por el propio usuario.</p>
        </div>

        <div class="section" id="art15">
            <div class="section-number">Artículo 15</div>
            <h2>Modificaciones a esta Política</h2>
            <p>TAM se reserva el derecho de actualizar esta Política de Privacidad cuando sea necesario, por cambios legales, tecnológicos o en la operación del negocio. Cualquier modificación será notificada a los usuarios mediante:</p>
            <ul>
                <li>Aviso visible en la plataforma al iniciar sesión.</li>
                <li>Correo electrónico a la dirección registrada.</li>
            </ul>
            <p>El uso continuado de la plataforma tras la notificación implica la aceptación de la política actualizada.</p>
        </div>

        <div class="section" id="art16">
            <div class="section-number">Artículo 16</div>
            <h2>Ley Aplicable y Jurisdicción</h2>
            <p>Estos Términos y Condiciones se rigen por las leyes de la República de Colombia. Cualquier controversia derivada de su interpretación o aplicación será resuelta ante los jueces y tribunales competentes de la ciudad de Cali, Valle del Cauca, sin perjuicio de los mecanismos de protección al consumidor establecidos por la Superintendencia de Industria y Comercio.</p>
        </div>

        <div class="section" id="art17">
            <div class="section-number">Artículo 17</div>
            <h2>Contacto y Canal de Atención</h2>
            <div class="contact-box">
                <p>Si tiene consultas sobre estos términos, el tratamiento de sus datos o desea ejercer sus derechos como titular, puede comunicarse con TAM a través de los siguientes canales:</p>
                <p>Correo: <a href="mailto:soporte@tam.com.co">soporte@tam.com.co</a></p>
                <p>Ciudad de atención: Cali, Valle del Cauca, Colombia</p>
                <p>Horario de respuesta: lunes a viernes, en días hábiles.</p>
            </div>
        </div>

        <div class="doc-actions">
            <a href="#inicio" class="back-to-top">Volver al inicio</a>
            <a href="{{ route('login') }}" class="terms-link-button">Volver al inicio de sesión</a>
        </div>

        <div class="doc-footer">
            &copy; 2026 TAM — Tienda de Tecnología y Accesorios Modernos. Todos los derechos reservados.
        </div>
    </div>
</div>
@endsection
