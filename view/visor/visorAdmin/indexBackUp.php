<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Comuna 13 🗺</title>
    <link rel="stylesheet" href="../../../resources/map/misc/img/dc.css">
    <script src="../../../resources/map/misc/lib/mscross-1.1.9.js" type="text/javascript"></script>
    <style>
        body {
            font-family: sans-serif;
        }
        #Layer1 {
            position: absolute;
            width: 162px;
            height: 158px;
            z-index: 101;
            left: 1100px;
            top: 26px;
        }
        #Layer2 {
            position: absolute;
            width: 200px;
            height: 20px;
            z-index: 102;
            left: 1100px;
            top: 250px;
        }
        #Layer2 form label{
            display: block;
        }
        #Layer3 {
            position: absolute;
            width: 200px;
            height: 20px;
            z-index: 102;
            left: 1100px;
            top: 490px;
        }

        .mscross{
            border-style: solid;
            border-color: #5C636A;
            border-width: 1px;
            border-radius: 0.25em;
        }
        input[type="checkbox"]:checked {
            accent-color: #0D6EFD;
        }

        td {
            text-align: left;
            vertical-align: middle;
        }
        img {
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="mscross" id="dc_main" style="overflow: hidden; width: 1000px; height: 630px; position: relative;"></div>
    <div id="Layer1">
        <div id="dc_main2" style="overflow: auto; width: 200px; height: 200px; position: relative;"></div>
    </div>
    <div id="Layer2">
        <h4>Capas comuna 13</h4>
            <form name="select_layers">
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[0]" value="comuna_13" hidden=""></label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[1]" value="manzanas_catrastrales">Manzanas Catastrales</label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[2]" value="barrios">Barrios</label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[3]" value="nomenclatura">Nomenclatura</label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[4]" value="laguna" hidden=""></label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[5]" value="senalizacion_vertical">Senalización vertical</label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[6]" value="reductores">Reductores</label>
                <label><input checked onClick="chgLayers()" type="checkbox" name="layer[7]" value="semaforos">Semáforos</label>
                <label><input onClick="chgLayers()" type="checkbox" name="layer[8]" value="accidentes">Lugar de accidentes</label>
                <label><input onClick="chgLayers()" type="checkbox" name="layer[9]" value="senales">Sol. Señales</label>
                <label><input onClick="chgLayers()" type="checkbox" name="layer[10]" value="sol_reductores">Sol. Reductores</label>
            </form>
    </div>
<!--    convenciones-->
    <div id="Layer3">
        <h4>Convenciones</h4>
        <table>
            <tr>
                <td><img src="../../../resources/img/Recurso%201.svg" style="width: 1.5vw"></td><td><label>Reductor de velocidad</label></td>
            </tr>
           <tr>
                <td><img src="../../../resources/img/Recurso%205.svg" style="width: 1.2vw"></td><td><label>Señal Vertical</label></td>
            </tr>
           <tr>
                <td><img src="../../../resources/img/Recurso%203.svg" style="width: 0.3vw"></td><td> <label>Semáforo</label></td>
            </tr>
           <tr>
                <td><img src="../../../resources/img/Recurso%204.svg" style="width: 0.3vw"></td><td><label>Incidente</label></td>
            </tr>
        </table>
    </div>
</body>
<script type="text/javascript">

    ///// capturamos el rol para operar las insersiones
    // let rolId = null;
    // window.addEventListener("message", function(event) {
    //     if (event.data.rolId) {
    //         rolId = parseInt(event.data.rolId);
    //         // console.log("Rol recibido:", rolId);
    //         aplicarRol(rolId);
    //     }
    // });


    var myMap1 = new msMap(document.getElementById("dc_main"), 'standardRight');
    myMap1.setCgi('/cgi-bin/mapserv.exe');
    myMap1.setMapFile('/ms4w/Apache/htdocs/gis/view/visor/comuna13_completo.map');
    myMap1.setFullExtent(-76.5150, -76.4750, 3.4150);
    myMap1.setLayers('comuna_13 manzanas_catrastrales barrios nomenclatura laguna senalizacion_vertical reductores semaforos accidentes senales sol_reductores');


    var myMap2 = new msMap(document.getElementById("dc_main2"));
    myMap2.setActionNone();
    myMap2.setFullExtent(-76.5150, -76.4750, 3.4150);
    myMap2.setMapFile('/ms4w/Apache/htdocs/gis/view/visor/comuna13_completo.map');
    myMap2.setLayers('comuna_13 manzanas_catrastrales barrios nomenclatura laguna senalizacion_vertical reductores semaforos accidentes senales sol_reductores');

    myMap1.setReferenceMap(myMap2);

    // function aplicarRol(rol) {
    //     if (rol === 2) {
    //         //console.log("Mostrar herramienta de inserción");
    //         var infola = new msTool('crear punto', infolay, '../../resources/map/misc/img/punto-de-mira.png', investiguen);
    //         myMap1.getToolbar(0).addMapTool(infola);
    //     } else {
    //         console.log("Rol sin permisos de inserción");
    //     }
    // }

    var infola = new msTool('crear punto', infolay, '../../resources/map/misc/img/punto-de-mira.png', investiguen);
    myMap1.getToolbar(0).addMapTool(infola);

    var consulta = new msTool('Consultar', consulay, '../../resources/map/misc/img/info.png', investiguen);
    myMap1.getToolbar(0).addMapTool(consulta);

    myMap1.redraw();
    myMap2.redraw();
    chgLayers();

    function chgLayers() {
        var list = "Layers ";
        var objForm = document.forms[0];
        for (let i = 0; i < objForm.length; i++) {
            if (objForm.elements["layer[" + i + "]"].checked) {
                list += objForm.elements["layer[" + i + "]"].value + " ";
            }
        }
        myMap1.setLayers(list);
        myMap1.redraw();
    }

    var seleccionado = false;

    function infolay(e, map) {
        map.getTagMap().style.cursor = "crosshair";
        seleccionado = true;
        seleccionado2 = false; // 👈 Desactiva "consultar"
    }

    var seleccionado2 = false;

    function consulay(e, map) {
        map.getTagMap().style.cursor = "crosshair";
        seleccionado2 = true;
        seleccionado = false; // 👈 Desactiva "crear punto"
    }

    function objectoAjax() {
        var xmlhttp = null;

        if (window.XMLHttpRequest) {
            xmlhttp = new XMLHttpRequest();
        } else if (window.ActiveXObject) {
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        return xmlhttp;
    }

    function propuesta() {
        return "INFO";
    }

    function investiguen(event, map, x, y, xx, yy) {
        if (seleccionado) {
            // alert("Coordenadas: x: " + x + " y: " + y + "\nReales : x: " + xx + " y: " + yy);
            alert("Crordenadas capturadas en:\nLongitud: "+xx+" Latitud: "+yy);

            // (async () => {
            //     try {
            //         const response = await fetch(`Insertar.php?x=${xx}&y=${yy}`);
            //         if (!response.ok) throw new Error("Error en la petición");
            //
            //         const result = await response.text();
            //         alert("✅ Punto insertado correctamente:\n" + result);
            //         console.log("Respuesta del servidor:", result);
            //         console.log("x:"+xx+" y: "+yy);
            //         myMap1.redraw();
            //         myMap2.redraw();
                    parent.document.getElementById("longitud").value = xx;
                    parent.document.getElementById("latitud").value = yy;
                    console.log("✔️ Coordenadas asignadas al formulario padre:", xx, yy);

            //     } catch (err) {
            //         console.error("❌ Error al insertar:", err);
            //         alert("Ocurrió un error al insertar el punto.");
            //     }
            // })();
        }

        if (seleccionado2) {
            (async () => {
                try {
                    const response = await fetch(`consultar.php?x=${xx}&y=${yy}`);
                    if (!response.ok) throw new Error("Consulta fallida");

                    const result = await response.text();
                    alert("📍 Consulta:\n" + result);
                    console.log("Consulta recibida:", result);
                } catch (error) {
                    console.error("❌ Error en la consulta:", error);
                    alert("Hubo un error al consultar el punto.");
                }
            })();
        }

        // resetear ambos estados y el cursor
        seleccionado = false;
        seleccionado2 = false;
        map.getTagMap().style.cursor = "default";
    }

</script>

