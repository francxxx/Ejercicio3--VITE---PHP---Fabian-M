<!doctype html>
<html lang="<?= e($lang ?? env('LANG_DEFAULT', 'eu')) ?>">
  <head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="<?= asset('favicon.svg') ?>">
    <link rel="canonical" href="<?= url('/eu') ?>">
    <title>Fabian C. Mongrut | Diseinu grafikoa, webgunea eta ehungintza</title>
    <meta name="description" content="Fabian C. Mongruten diseinu grafiko, web diseinu eta ehungintza diseinu proiektuak ezagutu.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= vite_tags($route['resources'] ?? null) ?>
  </head>
  <body>
    <?php require app_path('includes/eu/nav.php'); ?>

    <header class="header01">
      <img class="header01__media" src="<?= asset('assets/img/test/office.avif') ?>" alt="Diseinu estudio bateko lan-eremua">
      <div class="header01__content">
        <h1>Fabian C. Mongrut</h1>
        <p class="header01__text">Imajinazioak mugarik ez duen lekura ongietorria: proiektu bakoitza aldea sortzeko aukera berria da.</p>
        <a href="/eu/nire-zerbitzuak" class="boton">EZAGUTU NIRE ZERBITZUAK</a>
      </div>
    </header>

    <main>

      <section>
        <!-- Sección de Presentación de la empresa -->
        <!-- Art14 -->
        <article class="art14">
          <div class="content">
            <h2>FABIAN C. MONGRUT</h2>
            <p>Fabian Mongrut naiz, diseinatzaile grafikoa, web diseinatzailea eta ehungintza diseinatzailea. 20 urte baino gehiagoko esperientzia dut sektore grafikoan eta ehungintzan. Nire ibilbidean identitate korporatiboko, diseinu editorialeko, publizitateko, web garapeneko eta moda-industriarako estanpatuen sorkuntzako proiektuak garatu ditut, sormena, berrikuntza eta ikuspegi estrategikoa proiektu bakoitzean uztartuz.</p>
            <p>Nire esperientziari esker, ideiak bezero bakoitzaren beharretara egokitutako irtenbide bisual funtzional eta erakargarri bihurtzen ditut. Komunikatu, inspiratu eta eragina sortzen duten diseinuak egitea dut gustuko, azken joerak oinarri tekniko sendoarekin eta kalitatearekiko konpromisoarekin uztartuta.</p>
            <img src="<?= asset('assets/img/test/inicio fra.avif') ?>" alt="Fabian Mongrut, diseinatzailea">
          </div>
        </article>
      </section>

      <section id="zerbitzuak">
        <!-- sección de servicios -->
        <h2>HAUXE DA EGITEN DUDANA...</h2>

        <!-- Artículo 13-->
        <!-- Servicio de pintor -->
        <article class="art13">
            <img
                alt="" 
                title=""
                srcset="
                <?= asset('assets/img/test/diseño3.avif') ?> 1800w,
                <?= asset('assets/img/test/diseño2.avif') ?> 1200w
                "
                sizes="
                (max-width:800px) 900px,
                1500px
                "
                src="<?= asset('assets/img/test/diseño2.avif') ?>"
            >
            <div>
                <h3>DISEINU GRAFIKOA</h3>
                <p>Diseinatzaile grafiko batek tresna digitalak eta konposizio, kolore, tipografia eta sormenari buruzko ezagutzak erabiltzen ditu informatu, inspiratu edo konbentzitzen duten piezak sortzeko. Estetikaz gain, komunikazio-arazoak konpontzea eta marka, enpresa zein erakundeen identitatea indartzea du helburu.</p>
                <a href="/eu/nire-zerbitzuak" class="boton">GEHIAGO IRAKURRI</a>
            </div>
        </article>

        <!-- Artículo 13 invertido -->
        <!-- servicio de restaurador -->
        <article class="art13 upsidedown">
            <img
                alt="" 
                title=""
                srcset="
                <?= asset('assets/img/test/textil3.avif') ?> 1800w,
                <?= asset('assets/img/test/textil2.avif') ?> 1200w
                "
                sizes="
                (max-width:800px) 900px,
                1500px
                "
                src="<?= asset('assets/img/test/textil2.avif') ?>"
            >
            <div>
                <h3>EHUNGINTZA DISEINUA</h3>
                <p>Sormena, funtzionaltasuna eta teknika uztartzea du xede, merkatuaren joerei, bezeroen beharrei eta ekoizpen-prozesuei erantzuten dieten diseinu originalak sortzeko. Ehungintza diseinatzaileak koloreak, formak, ilustrazioak eta materialak lantzen ditu marka edo produktu bati nortasuna eta balioa ematen dioten bildumak garatzeko.</p>
                <a href="/eu/nire-zerbitzuak" class="boton">GEHIAGO IRAKURRI</a>
            </div>
        </article>

        <article class="art13">
            <img
                alt="Web diseinurako lanak"
                srcset="
                <?= asset('assets/img/test/web3.avif') ?> 1800w,
                <?= asset('assets/img/test/web2.avif') ?> 1200w
                "
                sizes="
                (max-width:800px) 900px,
                1500px
                "
                src="<?= asset('assets/img/test/web2.avif') ?>"
            >
            <div>
                <h3>WEB DISEINUA</h3>
                <p>Web diseinatzailea webgune baten itxura bisuala, egitura eta erabiltzaile-esperientzia sortzeaz arduratzen den profesionala da. Orrialde erakargarriak, funtzionalak eta nabigatzeko errazak garatzen ditu, informazioa argi egon dadin eta edozein gailutatik eskuragarri izan dadin.</p>
                <a href="/eu/nire-zerbitzuak" class="boton">GEHIAGO IRAKURRI</a>
            </div>
        </article>

      </section>

      <section>
        <!-- artForm02 ajax -->
        <article class="artForm02">          

            <h2>JARRI NIREKIN HARREMANETAN</h2>
            <div>
                <div class="contenedor-form">
                
                <img src="<?= asset('assets/img/icons/mail-solid.svg') ?>" alt="">
                                

                <!-- MODAL QUE SALE CUANDO SE ENVÍA EL FORM CON ÉXITO -->
                <div id="modal_envio">
                    <!-- nuestro modal con html y css -->
                    <h3 id="h3_modal_envio">Zure mezua bidali da</h3>
                    <p id="p_modal_envio">Eskerrik asko nirekin harremanetan jartzeagatik. Ahalik eta lasterren erantzungo dizut.</p>
                    <div class="boton" id="boton_modal_envio">Beste kontsulta bat idatzi</div>
                </div>

                <form id="idForAjax" action="/app/artForm02" method="post">
                    
                    <p class="error" id="errorForm02"></p>

                    <!-- nombre -->
                    <label for="nombreAjax">Izena *</label>
                    <input type="text" id="nombreAjax" name="nombre" placeholder="Idatzi hemen zure izena *">

                    <!-- teléfono -->
                    <label for="telefonoAjax">Telefonoa *</label>
                    <input type="tel" id="telefonoAjax" name="telefono" placeholder="Idatzi hemen zure telefonoa *">

                    <!-- Correo -->
                    <label for="emailAjax">Posta elektronikoa</label>
                    <input type="email" id="emailAjax" name="email" placeholder="Idatzi hemen zure posta elektronikoa">

                    <!-- Mensaje -->
                    <label for="mensajeAjax">Idatzi zure mezua</label>
                    <textarea name="mensaje" id="mensajeAjax" placeholder="Idatzi hemen zure mezua"></textarea>

                    <!-- términos -->
                    <div class="horizontal">
                    <label for="terminosAjax">Pribatutasun-baldintzak onartzea</label>
                    <input type="checkbox" name="terminos" id="terminosAjax">
                    </div>
                    

                    <!-- captcha -->
                    <label for="respuesta">Ebatzi</label>
                    <div class="horizontal">
                    <span id="num1ajax"></span>
                    <span id="operadorajax"></span>
                    <span id="num2ajax"></span>
                    <input type="text" name="respUser" id="respuestaajax" placeholder="Erantzuna" autocomplete="off">
                    <input type="hidden" name="respSystem" id="respSystemajax" value="">
                    </div>

                    <input type="hidden" name="url" value="<?= e($url) ?>">
                    <input type="hidden" name="lang" value="<?= e($lang) ?>">

                    <input type="submit" class="boton" value="Bidali" id="botonEnviarAjax">
                </form>
                
                <div class="moduloLoader01" id="moduloLoader01">
                    <!-- <svg version="1.1" id="L2" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                    viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                    <circle fill="none" stroke="#000000" stroke-width="4" stroke-miterlimit="10" cx="50" cy="50" r="48"/>
                    <line fill="none" stroke-linecap="round" stroke="#000000" stroke-width="4" stroke-miterlimit="10" x1="50" y1="50" x2="85" y2="50.5">
                        <animateTransform 
                            attributeName="transform" 
                            dur="2s"
                            type="rotate"
                            from="0 50 50"
                            to="360 50 50"
                            repeatCount="indefinite" />
                    </line>
                    <line fill="none" stroke-linecap="round" stroke="#000000" stroke-width="4" stroke-miterlimit="10" x1="50" y1="50" x2="49.5" y2="74">
                        <animateTransform 
                            attributeName="transform" 
                            dur="15s"
                            type="rotate"
                            from="0 50 50"
                            to="360 50 50"
                            repeatCount="indefinite" />
                    </line>
                    </svg> -->
                    <svg version="1.1" id="L7" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                        viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                    <path fill="#000000" d="M31.6,3.5C5.9,13.6-6.6,42.7,3.5,68.4c10.1,25.7,39.2,38.3,64.9,28.1l-3.1-7.9c-21.3,8.4-45.4-2-53.8-23.3
                        c-8.4-21.3,2-45.4,23.3-53.8L31.6,3.5z">
                            <animateTransform 
                            attributeName="transform" 
                            attributeType="XML" 
                            type="rotate"
                            dur="2s" 
                            from="0 50 50"
                            to="360 50 50" 
                            repeatCount="indefinite" />
                        </path>
                    <path fill="#000000" d="M42.3,39.6c5.7-4.3,13.9-3.1,18.1,2.7c4.3,5.7,3.1,13.9-2.7,18.1l4.1,5.5c8.8-6.5,10.6-19,4.1-27.7
                        c-6.5-8.8-19-10.6-27.7-4.1L42.3,39.6z">
                            <animateTransform 
                            attributeName="transform" 
                            attributeType="XML" 
                            type="rotate"
                            dur="1s" 
                            from="0 50 50"
                            to="-360 50 50" 
                            repeatCount="indefinite" />
                        </path>
                    <path fill="#000000" d="M82,35.7C74.1,18,53.4,10.1,35.7,18S10.1,46.6,18,64.3l7.6-3.4c-6-13.5,0-29.3,13.5-35.3s29.3,0,35.3,13.5
                        L82,35.7z">
                            <animateTransform 
                            attributeName="transform" 
                            attributeType="XML" 
                            type="rotate"
                            dur="2s" 
                            from="0 50 50"
                            to="360 50 50" 
                            repeatCount="indefinite" />
                        </path>
                    </svg>
                </div>

                </div>
                <div class="contenedor-info">
                <ul>
                    <li>
                    <a href="tel:+34943123123" target="_blank">
                        <img src="<?= asset('assets/img/icons/tel.svg') ?>" alt="" title="">
                        <span>943 123 123</span>
                    </a>
                    </li>
                    <li>
                    <a href="mailto:aranaz@webda.eus" target="_blank">
                        <img src="<?= asset('assets/img/icons/mail-solid.svg') ?>" alt="" title="">
                        <span>aranaz@webda.eus</span>
                    </a>
                    </li>
                    <li>
                    <a href="https://wa.me/628749350" target="_blank">
                        <img src="<?= asset('assets/img/icons/wa.svg') ?>" alt="" title="">
                        <span>628 749 350</span>
                    </a>
                    </li>
                    <li>
                    <a href="https://maps.app.goo.gl/Kh7rZM3WF1chSZSj7" target="_blank">
                        <img src="<?= asset('assets/img/icons/map-pin-solid.svg') ?>" alt="" title="">
                        <span>C/ Juan Fermín, Juan F. Gilisagasti Kalea, 4, 1º, 20018 Donostia / San Sebastián, Gipuzkoa</span>
                    </a>
                    </li>
                </ul>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1886.901188915529!2d-2.0047191655624914!3d43.29790730427824!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd51b013f0513629%3A0x57e4ff3311f619d9!2s%C3%81rea%20Escuela%20de%20Dise%C3%B1o%20y%20Nuevas%20Tecnolog%C3%ADas!5e1!3m2!1ses!2ses!4v1768584957042!5m2!1ses!2ses" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </article>
      </section>

    </main>
    

    <?php require app_path('includes/eu/footer.php'); ?>
  </body>
</html>
