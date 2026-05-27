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

        #quiz-container {
    width: 100%;
    max-width: 1000px;       /* límite de ancho */
    min-width: 320px;        /* ancho mínimo para móviles */
    margin: 2rem auto 0 auto; /* separa del menú arriba y centra horizontalmente */
    background-color: white;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease-in-out;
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
        
        <!-- Pantalla de inicio -->
        <!-- Pantalla de inicio -->
        <div id="start-screen" class="text-center">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800">Autoevaluación</h1>
            <p class="text-lg text-gray-600 mt-2 mb-8">{{ $leccion->titulo }}</p>
            <p class="text-gray-700 mb-8 text-left">
                Selecciona la respuesta que consideres correcta para cada una de las {{ count($quizData) }} preguntas. Recibirás retroalimentación instantánea.
            </p>
            <button id="start-btn" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Comenzar Examen
            </button>
        </div>


        <!-- Pantalla de preguntas -->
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

            <button id="next-btn" class="w-full mt-6 bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 hidden">
                Siguiente Pregunta
            </button>
        </div>

        <!-- Pantalla de resultados -->
        <div id="results-screen" class="hidden text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">¡Autoevaluación completada!</h2>
            <p class="text-xl text-gray-600 mb-6">Tu puntuación final es:</p>
            <div class="bg-indigo-100 text-indigo-800 text-5xl font-bold rounded-full w-32 h-32 flex items-center justify-center mx-auto mb-8" id="score-display">
                <!-- Puntuación final -->
            </div>
            <button id="restart-btn" class="w-full bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Intentar de Nuevo
            </button>
        </div>

    </div>

    <!-- Lógica del cuestionario -->
    <script>
        // --- DATOS DEL CUESTIONARIO ---
        const quizData = @json($quizData);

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
                score += 15;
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
            nextBtn.textContent = (currentQuestionIndex === quizData.length - 1) ? 'Ver Resultados' : 'Siguiente Pregunta';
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
    const maxScore = quizData.length * 15; // Puntuación máxima posible
    scoreDisplay.textContent = `${score}/${maxScore}`;


}

        // --- EVENT LISTENERS ---
        startBtn.addEventListener('click', startQuiz);
        nextBtn.addEventListener('click', showNextQuestion);
        restartBtn.addEventListener('click', startQuiz);

    // --- Asegurarse que el DOM esté cargado antes de usar funciones que manipulan elementos ---
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof createTabs === 'function') {
            createTabs(); // llama tu función solo si existe
        }
    });
    </script>
</body>
</html>
