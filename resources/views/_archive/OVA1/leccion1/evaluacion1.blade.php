<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoevaluación de "tipos de redes"</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .option-btn {
            color: #1f2937; /* gray-800 */
        }
        .option-btn.correct {
            background-color: #22c55e; /* green-500 */
            color: white;
            border-color: #16a34a; /* green-600 */
        }
        .option-btn.incorrect {
            background-color: #ef4444; /* red-500 */
            color: white;
            border-color: #dc2626; /* red-600 */
        }
        .option-btn:disabled {
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div id="quiz-container" class="w-full max-w-2xl bg-white p-6 sm:p-8 rounded-xl shadow-lg transition-all duration-500">
        
        <div id="start-screen" class="text-center">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800">Autoevaluación</h1>
            <p class="text-lg text-gray-600 mt-2 mb-8">Tipos de redes</p>
            <p class="text-gray-700 mb-8 text-left">Selecciona la respuesta que consideres correcta para cada una de las 4 preguntas. Recibirás retroalimentación instantánea.</p>
            <button id="start-btn" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Comenzar Examen</button>
        </div>

        <div id="question-screen" class="hidden">
            <div class="mb-6">
                <p class="text-sm font-semibold text-indigo-600" id="question-counter">Pregunta 1 de 4</p>
                <h2 class="text-xl sm:text-2xl font-semibold text-gray-900 mt-2" id="question-text"></h2>
            </div>

            <div id="options-container" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <!-- Opciones se generan aquí -->
            </div>

            <div id="feedback-container" class="hidden p-4 rounded-lg mt-4 text-sm">
                <p class="font-bold mb-2" id="feedback-title"></p>
                <p id="feedback-explanation"></p>
            </div>

            <button id="next-btn" class="w-full mt-6 bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 hidden">Siguiente Pregunta</button>
        </div>

        <div id="results-screen" class="hidden text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">¡Autoevaluación completada!</h2>
            <p class="text-xl text-gray-600 mb-6">Tu puntuación final es:</p>
            <div class="bg-indigo-100 text-indigo-800 text-5xl font-bold rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-8" id="score-display">
                <!-- Puntuación final -->
            </div>
            <button id="restart-btn" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Intentar de Nuevo</button>
        </div>

    </div>

    <script>
        // --- DATOS DEL CUESTIONARIO ---
        const quizData = [
            {
                question: "¿Cuál de las siguientes opciones describe mejor una red LAN?",
                options: [
                    { text: "Una red que conecta sucursales bancarias en distintos países.", correct: false, rationale: "Esta descripción corresponde a una red WAN (Wide Area Network), que conecta redes locales en grandes distancias geográficas."},
                    { text: "Una red de cobertura global basada en satélites.", correct: false, rationale: "Las redes basadas en satélites forman parte de las redes GAN, no de una LAN, ya que abarcan áreas muy extensas."},
                    { text: "Una red que conecta dispositivos dentro de un edificio o área local.", correct: true, rationale: "Una LAN (Local Area Network) conecta computadoras y dispositivos dentro de un área geográfica reducida, como una oficina, escuela o laboratorio." },
                    { text: "Una red que abarca toda una ciudad.", correct: false, rationale: "Una red que cubre una ciudad completa se denomina MAN (Metropolitan Area Network), no LAN." }
                ]
            },
            {
                question: "¿Las redes MAN son ideales para conectar dispositivos dentro de una misma habitación?",
                options: [
                    { text: "Verdadero", correct: false, rationale: "Una red MAN (Metropolitan Area Network) está diseñada para cubrir áreas grandes, como una ciudad o campus universitario, no espacios pequeños como una habitación." },
                    { text: "Falso", correct: true, rationale: "Las redes MAN no son adecuadas para una habitación; en ese caso se utiliza una red LAN, que conecta dispositivos dentro de un área local o reducida." },
                ]
            },
            {
                question: "¿Qué tipo de red utilizarías para conectar las oficinas de una empresa en distintas ciudades del mismo país?",
                options: [
                    { text: "LAN", correct: false, rationale: "Una red LAN (Local Area Network) se limita a un área pequeña. No es adecuada para conectar oficinas en diferentes ciudades." },
                    { text: "MAN", correct: false, rationale: "Una red MAN (Metropolitan Area Network) cubre una ciudad o zona metropolitana, pero no es suficiente para conectar oficinas en distintas ciudades del país." },
                    { text: "WAN", correct: true, rationale: "Una red WAN (Wide Area Network) está diseñada para conectar redes locales ubicadas en distintas ciudades o regiones geográficas amplias, ideal para empresas con múltiples sedes en el país." },
                    { text: "GAN", correct: false, rationale: "Una red GAN (Global Area Network) tiene alcance mundial, interconectando redes de distintos países o continentes, más allá del ámbito nacional." }
                ]
            },
            {
                question: "Una red ________ se caracteriza por utilizar satélites y ofrecer cobertura a nivel mundial.",
                options: [
                    { text: "LAN", correct: false, rationale: "Una red LAN (Local Area Network) solo cubre áreas pequeñas, sin alcance global ni uso de satélites." },
                    { text: "MAN", correct: false, rationale: "Una red MAN (Metropolitan Area Network) conecta redes dentro de una misma ciudad o zona metropolitana, sin llegar a nivel mundial." },
                    { text: "WAN", correct: false, rationale: "Una red WAN (Wide Area Network) puede abarcar países o regiones, pero no necesariamente tiene cobertura global ni depende directamente de satélites." },
                    { text: "GAN", correct: true, rationale: "Una red GAN (Global Area Network) ofrece cobertura mundial y suele utilizar enlaces satelitales y otras tecnologías para interconectar redes a escala global." }
                ]
 
            },
            {
                question: "Un bloque de 0.29 kg unido a un resorte horizontal (k=97 N/m) oscila sin fricción. Si la amplitud del movimiento es 12.0 cm, ¿cuál es la velocidad máxima del bloque?",
                options: [
                    { text: "2.19 m/s", correct: true, rationale: "La energía potencial máxima del resorte (1/2*k*A^2) es igual a la energía cinética máxima (1/2*m*v_max^2). Resolviendo para v_max se obtiene la respuesta." },
                    { text: "40.14 m/s", correct: false, rationale: "Este valor es muy alto. Podría ser el resultado de un error en las unidades, como no convertir la amplitud de cm a m." },
                    { text: "0.70 m/s", correct: false, rationale: "Este resultado es demasiado bajo y podría deberse a un error de cálculo o a una confusión en las fórmulas de energía." },
                    { text: "18.29 m/s", correct: false, rationale: "Este valor parece ser el resultado de un error al tomar la raíz cuadrada o al aplicar la fórmula de conservación de energía." }
                ]
            },
            {
                question: "Si una LAN es como una biblioteca dentro de una escuela y una MAN como un sistema de metro que conecta varias estaciones, ¿qué analogía representa mejor una WAN?",
                options: [
                    { 
                        text: "Una red de autopistas que conecta ciudades y países.", 
                        correct: true, 
                        rationale: "Representa la cobertura amplia y conexión de múltiples redes de una WAN." 
                    },
                    { 
                        text: "Una línea de metro que conecta estaciones dentro de una ciudad.", 
                        correct: false, 
                        rationale: "No tiene la cobertura amplia que caracteriza a una WAN." 
                    },
                    { 
                        text: "Una biblioteca interna de la escuela.", 
                        correct: false, 
                        rationale: "Su alcance limitado no coincide con la escala de una WAN." 
                    },
                    { 
                        text: "Una red de satélites que rodea la Tierra.", 
                        correct: false, 
                        rationale: "Representa una GAN, que tiene cobertura global, más allá de la WAN." 
                    }
                ]
            }
        ];

        // --- ELEMENTOS DEL DOM ---
        const startScreen = document.getElementById('start-screen');
        const questionScreen = document.getElementById('question-screen');
        const resultsScreen = document.getElementById('results-screen');

        const startBtn = document.getElementById('start-btn');
        const restartBtn = document.getElementById('restart-btn');
        const nextBtn = document.getElementById('next-btn');
        
        const questionCounter = document.getElementById('question-counter');
        const questionText = document.getElementById('question-text');
        const optionsContainer = document.getElementById('options-container');
        
        const feedbackContainer = document.getElementById('feedback-container');
        const feedbackTitle = document.getElementById('feedback-title');
        const feedbackExplanation = document.getElementById('feedback-explanation');
        
        const scoreDisplay = document.getElementById('score-display');

        // --- LÓGICA DEL CUESTIONARIO ---
        let currentQuestionIndex = 0;
        let score = 0;

        function startQuiz() {
            startScreen.classList.add('hidden');
            resultsScreen.classList.add('hidden');
            questionScreen.classList.remove('hidden');
            currentQuestionIndex = 0;
            score = 0;
            loadQuestion();
        }

        function loadQuestion() {
            // Resetear estado
            feedbackContainer.classList.add('hidden');
            nextBtn.classList.add('hidden');

            const currentQuestion = quizData[currentQuestionIndex];

            questionCounter.textContent = `Pregunta ${currentQuestionIndex + 1} de ${quizData.length}`;
            questionText.textContent = currentQuestion.question;

            optionsContainer.innerHTML = '';
            currentQuestion.options.forEach(option => {
                const button = document.createElement('button');
                button.textContent = option.text;
                button.classList.add('option-btn', 'w-full', 'p-4', 'border-2', 'rounded-lg', 'text-left', 'transition-colors', 'duration-200', 'hover:bg-gray-100', 'focus:outline-none', 'focus:ring-2', 'focus:ring-indigo-400');
                button.onclick = () => selectAnswer(button, option);
                optionsContainer.appendChild(button);
            });
        }

        function selectAnswer(button, selectedOption) {
            const optionButtons = optionsContainer.querySelectorAll('.option-btn');
            optionButtons.forEach(btn => btn.disabled = true);

            feedbackContainer.classList.remove('hidden');

            if (selectedOption.correct) {
                score++;
                button.classList.add('correct');
                feedbackContainer.classList.remove('bg-red-100', 'text-red-800');
                feedbackContainer.classList.add('bg-green-100', 'text-green-800');
                feedbackTitle.textContent = '¡Correcto!';
                feedbackExplanation.textContent = selectedOption.rationale;
            } else {
                button.classList.add('incorrect');
                feedbackContainer.classList.remove('bg-green-100', 'text-green-800');
                feedbackContainer.classList.add('bg-red-100', 'text-red-800');
                feedbackTitle.textContent = 'Incorrecto';

                const correctOption = quizData[currentQuestionIndex].options.find(opt => opt.correct);
                // **CAMBIO CLAVE AQUÍ**
                feedbackExplanation.textContent = `La respuesta correcta es "${correctOption.text}". Explicación: ${correctOption.rationale}`;

                optionButtons.forEach((btn, index) => {
                    if (quizData[currentQuestionIndex].options[index].correct) {
                        btn.classList.add('correct');
                    }
                });
            }

            nextBtn.classList.remove('hidden');
            if (currentQuestionIndex === quizData.length - 1) {
                nextBtn.textContent = 'Ver Resultados';
            } else {
                nextBtn.textContent = 'Siguiente Pregunta';
            }
        }

        function showNextQuestion() {
            currentQuestionIndex++;
            if (currentQuestionIndex < quizData.length) {
                loadQuestion();
            } else {
                showResults();
            }
        }

        function showResults() {
            questionScreen.classList.add('hidden');
            resultsScreen.classList.remove('hidden');
            scoreDisplay.textContent = `${score}/${quizData.length}`;
        }

        // --- EVENT LISTENERS ---
        startBtn.addEventListener('click', startQuiz);
        nextBtn.addEventListener('click', showNextQuestion);
        restartBtn.addEventListener('click', startQuiz);

    </script>
</body>
</html>

    </div>

    @push('styles')
        <!-- CSS de CodePen -->
        <style>
            {!! $css !!}
body {
    font-family: 'Inter', sans-serif;
    background-color: #f3f4f6; /* bg-gray-100 */
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 1rem; /* p-4 */
}
.option-btn {
    color: #1f2937; /* gray-800 */
}
.option-btn.correct {
    background-color: #22c55e; /* green-500 */
    color: white;
    border-color: #16a34a; /* green-600 */
}
.option-btn.incorrect {
    background-color: #ef4444; /* red-500 */
    color: white;
    border-color: #dc2626; /* red-600 */
}
.option-btn:disabled {
    cursor: not-allowed;
}
        </style>
    @endpush

    @push('scripts')
        <!-- JS de CodePen -->
        <script>
            {!! $js !!}

// --- DATOS DEL CUESTIONARIO ---
const quizData = [
    {
        question: "Una masa de 1.53 kg se engancha al extremo de un resorte vertical (k=89 N/m) y se suelta desde el reposo (en la posición de equilibrio del resorte). ¿Cuál es la distancia máxima que se estirará el resorte hacia abajo?",
        options: [
            { text: "0.337 m", correct: true, rationale: "Al igualar la energía potencial gravitacional (m*g*x) con la energía potencial del resorte (1/2*k*x^2), y resolver para x, se obtiene 2*m*g/k, que es aproximadamente 0.337 m." },
            { text: "0.168 m", correct: false, rationale: "Esta sería la posición de equilibrio donde la fuerza del resorte (kx) iguala al peso (mg), pero no es el estiramiento máximo cuando se suelta desde el reposo." },
            { text: "3.302 m", correct: false, rationale: "Este resultado podría provenir de un error de cálculo o de una mala aplicación de las fórmulas de energía." },
            { text: "0.034 m", correct: false, rationale: "Este resultado podría obtenerse si se omite la aceleración debida a la gravedad (g) en el cálculo de la energía (2*m/k)." }
        ]
    },
    {
        question: "Desde una altura vertical de 1.6 m, un bloque de 1.93 kg se suelta en un plano inclinado a 30° (μ=0.22). Al final del plano hay un resorte (k=2020 N/m). ¿Cuál es su compresión máxima?",
        options: [
            { text: "0.173 m", correct: false, rationale: "Este resultado podría obtenerse si no se considera el trabajo realizado por la fricción." },
            { text: "0.067 m", correct: false, rationale: "Este valor es demasiado bajo y podría ser el resultado de un error en el cálculo de la energía o la distancia." },
            { text: "13.441 m", correct: false, rationale: "Este valor es extremadamente grande y probablemente se deba a un error significativo en la configuración de la ecuación de conservación de energía." },
            { text: "0.134 m", correct: true, rationale: "La energía potencial inicial (mgh) se iguala a la suma de la energía almacenada en el resorte (1/2*k*x^2) y el trabajo perdido por la fricción (μ*N*d), donde N es la fuerza normal y d es la distancia total recorrida." }
        ]
    },
    {
        question: "Un bloque de 2.36 kg se desliza sobre una superficie horizontal sin fricción a una velocidad de 3.61 m/s. Choca contra un resorte y lo comprime 13.0 cm antes de detenerse momentáneamente. ¿Cuál es la constante de resorte (k) del resorte?",
        options: [
            { text: "18.2 N/m", correct: false, rationale: "Este valor es demasiado bajo, probablemente debido a un error en la conversión de unidades de la compresión (de cm a m)." },
            { text: "1819.9 N/m", correct: true, rationale: "Al igualar la energía cinética inicial (1/2*m*v^2) con la energía potencial del resorte (1/2*k*x^2) y resolver para k, se obtiene el valor correcto. No olvides convertir los centímetros a metros." },
            { text: "118.3 N/m", correct: false, rationale: "Este resultado puede surgir de un error de cálculo al resolver la ecuación de energía." },
            { text: "177.9 N/m", correct: false, rationale: "Este valor podría ser el resultado de olvidar elevar al cuadrado la velocidad o la compresión en la fórmula de energía." }
        ]
    },
    {
        question: "Un bloque de 0.29 kg unido a un resorte horizontal (k=97 N/m) oscila sin fricción. Si la amplitud del movimiento es 12.0 cm, ¿cuál es la velocidad máxima del bloque?",
        options: [
            { text: "2.19 m/s", correct: true, rationale: "La energía potencial máxima del resorte (1/2*k*A^2) es igual a la energía cinética máxima (1/2*m*v_max^2). Resolviendo para v_max se obtiene la respuesta." },
            { text: "40.14 m/s", correct: false, rationale: "Este valor es muy alto. Podría ser el resultado de un error en las unidades, como no convertir la amplitud de cm a m." },
            { text: "0.70 m/s", correct: false, rationale: "Este resultado es demasiado bajo y podría deberse a un error de cálculo o a una confusión en las fórmulas de energía." },
            { text: "18.29 m/s", correct: false, rationale: "Este valor parece ser el resultado de un error al tomar la raíz cuadrada o al aplicar la fórmula de conservación de energía." }
        ]
    },
    {
        question: "Una catapulta en la cima de un castillo de 16.2 m de altura utiliza un resorte (k=10981 N/m) que se expande 0.69 m para lanzar un proyectil de 127.1 kg. ¿Cuál es la velocidad del proyectil justo antes de tocar el suelo?",
        options: [
            { text: "6.41 m/s", correct: false, rationale: "Este resultado podría ignorar la energía potencial gravitacional inicial o la energía potencial del resorte." },
            { text: "18.94 m/s", correct: true, rationale: "La suma de la energía potencial inicial del resorte (1/2*k*x^2) y la energía potencial gravitacional (m*g*h) se convierte en energía cinética (1/2*m*v^2) justo antes de tocar el suelo." },
            { text: "37.88 m/s", correct: false, rationale: "Este valor es demasiado alto y puede ser el resultado de un error en el cálculo de la energía o una suma incorrecta de las energías potenciales." },
            { text: "17.82 m/s", correct: false, rationale: "Este valor está cerca, pero puede ser el resultado de un pequeño error de cálculo o de redondear prematuramente." }
        ]
    },
    {
        question: "Un bloque de 2.62 kg se suelta desde el reposo en un plano inclinado sin fricción con un ángulo de 35°. Se desliza una distancia de 2.77 m antes de golpear un resorte con constante k=348 N/m. ¿Cuál es la compresión máxima del resorte?",
        options: [
            { text: "52.837 m", correct: false, rationale: "Este valor es extremadamente grande y probablemente se deba a un error en el cálculo de la altura vertical o a un error en la fórmula de energía." },
            { text: "0.639 m", correct: false, rationale: "Este resultado podría obtenerse si se usa incorrectamente la distancia a lo largo del plano en lugar de la altura vertical para la energía potencial gravitacional." },
            { text: "0.484 m", correct: false, rationale: "Este valor está cerca, pero puede ser el resultado de un error de cálculo al resolver la ecuación cuadrática de energía." },
            { text: "0.528 m", correct: true, rationale: "La energía potencial gravitacional (m*g*h) donde h = d*sin(θ) es igual a la energía potencial elástica (1/2*k*x^2). Resolver la ecuación resultante para x da la compresión máxima." }
        ]
    },
    {
        question: "Se requieren 3.1 J de trabajo para estirar un resorte 2.2 cm desde su posición de equilibrio. ¿Cuánto trabajo ADICIONAL se necesita para estirarlo otros 2.3 cm?",
        options: [
            { text: "19.6 J", correct: false, rationale: "Este podría ser el trabajo total para estirar el resorte la distancia completa (4.5 cm), no el trabajo adicional requerido." },
            { text: "12.9 J", correct: false, rationale: "Este resultado puede surgir de un error de cálculo o de una mala interpretación de lo que significa 'trabajo adicional'." },
            { text: "3.4 J", correct: false, rationale: "Este podría ser el trabajo calculado para estirar el resorte solo los 2.3 cm adicionales desde una posición de reposo, lo cual es incorrecto." },
            { text: "9.8 J", correct: true, rationale: "Primero, usa W = 1/2*k*x_1^2 para encontrar k. Luego, calcula el trabajo total W_total = 1/2*k*(x_1+x_2)^2. El trabajo adicional es W_total - W_inicial." }
        ]
    },
    {
        question: "Un resorte (k=173 N/m) en una mesa de 0.93 m de altura se comprime 37.0 cm para lanzar horizontalmente un bloque de 0.2 kg. ¿A qué distancia horizontal de la mesa caerá el bloque?",
        options: [
            { text: "9.48 m", correct: false, rationale: "Este resultado es demasiado grande y podría deberse a un error en el cálculo del tiempo de vuelo o de la velocidad inicial." },
            { text: "0.44 m", correct: false, rationale: "Este es aproximadamente el tiempo de vuelo, no la distancia horizontal. Recuerda que la distancia es velocidad por tiempo." },
            { text: "10.88 m", correct: false, rationale: "Este valor podría resultar de un error en la conversión de unidades (cm a m) para la compresión del resorte." },
            { text: "4.74 m", correct: true, rationale: "Primero, iguala la energía del resorte (1/2*k*x^2) a la energía cinética (1/2*m*v^2) para encontrar v. Luego, calcula el tiempo de caída con y = 1/2*g*t^2. Finalmente, la distancia es d = v*t." }
        ]
    },
    {
        question: "Un cañón de resorte con una constante k = 616 N/m se comprime 10.3 cm para lanzar verticalmente un proyectil de 63 g. ¿Qué altura máxima alcanzará el proyectil con respecto a su punto de lanzamiento?",
        options: [
            { text: "5.29 m", correct: true, rationale: "La energía potencial del resorte (1/2*k*x^2) se convierte en energía potencial gravitacional (m*g*h). Asegúrate de convertir todas las unidades a kg y metros." },
            { text: "102.77 m", correct: false, rationale: "Este valor es muy alto. Verifica las conversiones de unidades, especialmente de gramos a kilogramos y de centímetros a metros." },
            { text: "51.84 m", correct: false, rationale: "Este resultado podría surgir si se olvida el factor de 1/2 en la fórmula de la energía del resorte." },
            { text: "0.01 m", correct: false, rationale: "Este valor es demasiado bajo y sugiere un error significativo en la configuración de la ecuación de conservación de la energía." }
        ]
    },
    {
        question: "Una masa de 0.71 kg se cuelga de un resorte vertical con una constante de resorte k = 213 N/m. ¿Cuánto se estira el resorte una vez que la masa alcanza el equilibrio y queda en reposo?",
        options: [
            { text: "0.1 cm", correct: false, rationale: "Este resultado es demasiado pequeño y puede deberse a un error de cálculo o de unidades." },
            { text: "3061.2 cm", correct: false, rationale: "Este valor es extremadamente grande. Podrías haber invertido la división en la fórmula de la Ley de Hooke." },
            { text: "0.0 cm", correct: false, rationale: "El resorte debe estirarse para soportar el peso de la masa; no puede ser cero." },
            { text: "3.3 cm", correct: true, rationale: "Usando la Ley de Hooke en equilibrio (F = kx), donde la fuerza es el peso (F = mg), se resuelve para x: x = mg/k. El resultado convertido a cm es 3.3 cm." }
        ]
    }
];

// --- ELEMENTOS DEL DOM ---
const startScreen = document.getElementById('start-screen');
const questionScreen = document.getElementById('question-screen');
const resultsScreen = document.getElementById('results-screen');

const startBtn = document.getElementById('start-btn');
const restartBtn = document.getElementById('restart-btn');
const nextBtn = document.getElementById('next-btn');

const questionCounter = document.getElementById('question-counter');
const questionText = document.getElementById('question-text');
const optionsContainer = document.getElementById('options-container');

const feedbackContainer = document.getElementById('feedback-container');
const feedbackTitle = document.getElementById('feedback-title');
const feedbackExplanation = document.getElementById('feedback-explanation');

const scoreDisplay = document.getElementById('score-display');

// --- LÓGICA DEL CUESTIONARIO ---
let currentQuestionIndex = 0;
let score = 0;

function startQuiz() {
    startScreen.classList.add('hidden');
    resultsScreen.classList.add('hidden');
    questionScreen.classList.remove('hidden');
    currentQuestionIndex = 0;
    score = 0;
    loadQuestion();
}

function loadQuestion() {
    // Resetear estado
    feedbackContainer.classList.add('hidden');
    nextBtn.classList.add('hidden');

    const currentQuestion = quizData[currentQuestionIndex];

    questionCounter.textContent = `Pregunta ${currentQuestionIndex + 1} de ${quizData.length}`;
    questionText.textContent = currentQuestion.question;

    optionsContainer.innerHTML = '';
    currentQuestion.options.forEach(option => {
        const button = document.createElement('button');
        button.textContent = option.text;
        button.classList.add('option-btn', 'w-full', 'p-4', 'border-2', 'rounded-lg', 'text-left', 'transition-colors', 'duration-200', 'hover:bg-gray-100', 'focus:outline-none', 'focus:ring-2', 'focus:ring-indigo-400');
        button.onclick = () => selectAnswer(button, option);
        optionsContainer.appendChild(button);
    });
}

function selectAnswer(button, selectedOption) {
    const optionButtons = optionsContainer.querySelectorAll('.option-btn');
    optionButtons.forEach(btn => btn.disabled = true);

    feedbackContainer.classList.remove('hidden');

    if (selectedOption.correct) {
        score++;
        button.classList.add('correct');
        feedbackContainer.classList.remove('bg-red-100', 'text-red-800');
        feedbackContainer.classList.add('bg-green-100', 'text-green-800');
        feedbackTitle.textContent = '¡Correcto!';
        feedbackExplanation.textContent = selectedOption.rationale;
    } else {
        button.classList.add('incorrect');
        feedbackContainer.classList.remove('bg-green-100', 'text-green-800');
        feedbackContainer.classList.add('bg-red-100', 'text-red-800');
        feedbackTitle.textContent = 'Incorrecto';

        const correctOption = quizData[currentQuestionIndex].options.find(opt => opt.correct);
        feedbackExplanation.textContent = `La respuesta correcta es "${correctOption.text}". Explicación: ${correctOption.rationale}`;

        optionButtons.forEach((btn, index) => {
            if (quizData[currentQuestionIndex].options[index].correct) {
                btn.classList.add('correct');
            }
        });
    }

    nextBtn.classList.remove('hidden');
    if (currentQuestionIndex === quizData.length - 1) {
        nextBtn.textContent = 'Ver Resultados';
    } else {
        nextBtn.textContent = 'Siguiente Pregunta';
    }
}

function showNextQuestion() {
    currentQuestionIndex++;
    if (currentQuestionIndex < quizData.length) {
        loadQuestion();
    } else {
        showResults();
    }
}

function showResults() {
    questionScreen.classList.add('hidden');
    resultsScreen.classList.remove('hidden');
    scoreDisplay.textContent = `${score}/${quizData.length}`;
}

// --- EVENT LISTENERS ---
startBtn.addEventListener('click', startQuiz);
nextBtn.addEventListener('click', showNextQuestion);
restartBtn.addEventListener('click', startQuiz);
        </script>
