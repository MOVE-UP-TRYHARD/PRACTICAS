<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro de Especies</title>
    <style>
        /* Estilos para el formulario */
        .formulario-registro {
            font-family: Arial, sans-serif;
            margin: 20px auto;
            padding: 20px;
            max-width: 800px;
            background-color: #f0f8ff;
            color: #333;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .formulario-registro h2, .formulario-registro h3, .formulario-registro h4 {
            color: #0066cc;
            margin-top: 20px;
        }
        .formulario-registro .hidden {
            display: none;
        }
        .formulario-registro label {
            margin-top: 10px;
            display: block;
            font-weight: bold;
        }
        .formulario-registro input[type="text"], 
        .formulario-registro input[type="file"], 
        .formulario-registro select, 
        .formulario-registro textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .formulario-registro button {
            background-color: #0066cc;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        .formulario-registro button:hover {
            background-color: #005bb5;
        }
        .formulario-registro .image-section, 
        .formulario-registro .cycle-section {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #0066cc;
            border-radius: 4px;
            background-color: #e6f2ff;
        }
        .formulario-registro .add-image {
            width: 100%;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px dashed #0066cc;
            border-radius: 4px;
            background-color: #f9f9f9;
            cursor: pointer;
            margin-bottom: 20px;
            font-size: 24px;
            color: #0066cc;
        }
        .formulario-registro .add-image:hover {
            background-color: #e6f2ff;
        }
        .formulario-registro .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 10px 0;
        }
        .formulario-registro .checkbox-group label {
            display: flex;
            align-items: center;
            font-weight: normal;
        }
        .formulario-registro .checkbox-group input {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="formulario-registro">
        <h2>Formulario de Registro de Especies de Insectos</h2>
        {{-- Mostar errores de validación --}}
        @if ($errors->any())
            <div style="background-color: #ffdddd; border-left: 6px solid #f44336; margin-bottom: 15px; padding: 15px;">
                <strong>¡Ups! Hubo algunos problemas con tu entrada.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="registro-especie-form" action="{{ route('especies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Datos Generales -->
            <h3>Datos Generales</h3>
            <label for="nombre_comun">Nombre Común:</label>
            <input type="text" id="nombre_comun" name="nombre_comun" value="{{ old('nombre_comun') }}" required>
            
            <label for="nombre_cientifico">Nombre Científico:</label>
            <input type="text" id="nombre_cientifico" name="nombre_cientifico" value="{{ old('nombre_cientifico') }}" required>
            
            <label for="detalle_general">Detalle General:</label>
            <textarea id="detalle_general" name="detalle_general" rows="4" required>{{ old('detalle_general') }}</textarea>
            
            <!-- Orden -->
            <h3>Orden</h3>
            <label for="orden">Selecciona el orden:</label>
            <select id="orden" name="orden" onchange="showTaxonomy()" required>
                <option value="" disabled selected>-- Seleccionar --</option>
                <option value="Orthoptera" @if(old('orden') == 'Orthoptera') selected @endif>Orthoptera</option>
                <option value="Hemiptera" @if(old('orden') == 'Hemiptera') selected @endif>Hemiptera</option>
                <option value="Hymenoptera" @if(old('orden') == 'Hymenoptera') selected @endif>Hymenoptera</option>
                <option value="Coleoptera" @if(old('orden') == 'Coleoptera') selected @endif>Coleoptera</option>
                <option value="Lepidoptera" @if(old('orden') == 'Lepidoptera') selected @endif>Lepidoptera</option>
                <option value="Diptera" @if(old('orden') == 'Diptera') selected @endif>Diptera</option>
            </select>
            
            <!-- Taxonomía -->
            <div id="taxonomia" class="{{ old('orden') ? '' : 'hidden' }}">
                <h3>Taxonomía</h3>
                
                <label for="familia">Familia:</label>
                <input type="text" id="familia" name="familia" value="{{ old('familia') }}" required>
                
                <label for="genero">Género:</label>
                <input type="text" id="genero" name="genero" value="{{ old('genero') }}" required>
                
                <label for="especie">Especie:</label>
                <input type="text" id="especie" name="especie" value="{{ old('especie') }}" required>
                
                <div class="taxonomia-fixed">
                    <p><strong>Dominio:</strong> Eukarya</p>
                    <p><strong>Reino:</strong> Animalia</p>
                    <p><strong>Filo:</strong> Arthropoda</p>
                    <p><strong>Clase:</strong> Insecta</p>
                </div>
            </div>
            
            <!-- Morfología -->
            <h3>Morfología</h3>
            <div class="image-section">
                <label for="imagen_completa">Imagen completa:</label>
                <input type="file" id="imagen_completa" name="imagen_completa" accept="image/*" required>
                <label for="descripcion_completa">Descripción:</label>
                <input type="text" id="descripcion_completa" name="descripcion_completa" value="{{ old('descripcion_completa') }}" required>
            </div>
            
            <div class="image-section">
                <label for="imagen_cabeza">Imagen cabeza:</label>
                <input type="file" id="imagen_cabeza" name="imagen_cabeza" accept="image/*" required>
                <label for="descripcion_cabeza">Descripción:</label>
                <input type="text" id="descripcion_cabeza" name="descripcion_cabeza" value="{{ old('descripcion_cabeza') }}" required>
            </div>
            
            <div class="image-section">
                <label for="imagen_torax">Imagen tórax:</label>
                <input type="file" id="imagen_torax" name="imagen_torax" accept="image/*" required>
                <label for="descripcion_torax">Descripción:</label>
                <input type="text" id="descripcion_torax" name="descripcion_torax" value="{{ old('descripcion_torax') }}" required>
            </div>
            
            <div class="image-section">
                <label for="imagen_abdomen">Imagen abdomen:</label>
                <input type="file" id="imagen_abdomen" name="imagen_abdomen" accept="image/*" required>
                <label for="descripcion_abdomen">Descripción:</label>
                <input type="text" id="descripcion_abdomen" name="descripcion_abdomen" value="{{ old('descripcion_abdomen') }}" required>
            </div>
            
            <div class="image-section">
                <label for="imagen_pata">Imagen pata:</label>
                <input type="file" id="imagen_pata" name="imagen_pata" accept="image/*" required>
                <label for="descripcion_pata">Descripción:</label>
                <input type="text" id="descripcion_pata" name="descripcion_pata" value="{{ old('descripcion_pata') }}" required>
            </div>
            
            <!-- Metamorfosis -->
            <div id="metamorfosis" class="{{ old('orden') ? '' : 'hidden' }}">
                <h3>Metamorfosis</h3>
                <input type="hidden" id="tipo_metamorfosis" name="tipo_metamorfosis">
                
                <div id="ciclos-vida"></div>
                {{-- El botón se oculta, la lógica se dispara con el onchange del orden --}}
            </div>
            
            <div style="margin-top: 30px; text-align: center;">
                <button type="submit">Guardar</button>
                <button type="button" onclick="cancelarRegistro()">Cancelar</button>
            </div>
        </form>
    </div>

    <script>
        // Disparar la lógica al cargar la página si hay un valor "old" para el orden
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('orden').value) {
                showTaxonomy();
            }
        });

        function showTaxonomy() {
            const order = document.getElementById("orden").value;
            document.getElementById("taxonomia").classList.remove("hidden");
            
            const metamorfosisSection = document.getElementById("metamorfosis");
            metamorfosisSection.classList.remove("hidden");

            const isHemimetabola = (order === "Orthoptera" || order === "Hemiptera");
            document.getElementById("tipo_metamorfosis").value = isHemimetabola ? "Hemimetabola" : "Holometabola";

            // Generar los ciclos de vida automáticamente
            generarCiclosVida();
        }

        function generarCiclosVida() {
            const container = document.getElementById("ciclos-vida");
            const order = document.getElementById("orden").value;
            container.innerHTML = ''; // Limpiar ciclos anteriores

            let etapas = [];
            if (order === "Orthoptera" || order === "Hemiptera") {
                etapas = ["Huevo", "Ninfa", "Adulto"];
            } else {
                etapas = ["Huevo", "Larva", "Pupa", "Adulto"];
            }

            etapas.forEach((etapa, index) => {
                const etapaLower = etapa.toLowerCase();
                const cicloSection = document.createElement("div");
                cicloSection.classList.add("cycle-section");
                cicloSection.innerHTML = `
                    <h4>${etapa}</h4>
                    <input type="hidden" name="ciclo[${index}][etapa]" value="${etapa}">

                    <label for="ciclo_${index}_imagen">Imagen:</label>
                    <input type="file" id="ciclo_${index}_imagen" name="ciclo[${index}][imagen]" accept="image/*" required>

                    <label for="ciclo_${index}_alimentacion">Alimentación:</label>
                    <input type="text" id="ciclo_${index}_alimentacion" name="ciclo[${index}][alimentacion]" required>

                    <label for="ciclo_${index}_habitat">Hábitat:</label>
                    <input type="text" id="ciclo_${index}_habitat" name="ciclo[${index}][habitat]" required>

                    <label>Métodos de Control:</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="ciclo[${index}][control][]" value="Cultural"> Cultural</label>
                        <label><input type="checkbox" name="ciclo[${index}][control][]" value="Biológico"> Biológico</label>
                        <label><input type="checkbox" name="ciclo[${index}][control][]" value="Químico"> Químico</label>
                        <label><input type="checkbox" name="ciclo[${index}][control][]" value="MIP"> MIP</label>
                    </div>

                    <label for="ciclo_${index}_detalle_control">Detalle de Control:</label>
                    <textarea id="ciclo_${index}_detalle_control" name="ciclo[${index}][detalle_control]" rows="3" placeholder="Escribe aquí..."></textarea>
                `;
                container.appendChild(cicloSection);
            });
        }

        function cancelarRegistro() {
            // Asumiendo que tienes una ruta llamada 'coleccion'. Si no, ajusta la URL.
            window.location.href = '{{ route("coleccion") }}';
        }
    </script>
</body>
</html>
