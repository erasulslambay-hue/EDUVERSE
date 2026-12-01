
// =====================================
// 1. СОХРАНЕНИЕ ДАННЫХ
// =====================================

let startedCourses = JSON.parse(
    localStorage.getItem("startedCourses") || "[]"
);

let completedLessons = Number(
    localStorage.getItem("completedLessons") || 0
);

let lastScore = Number(
    localStorage.getItem("lastScore") || 0
);

// =====================================
// 2. ФИЛЬТРАЦИЯ КУРСОВ
// =====================================

const filterButtons = document.querySelectorAll(".filter");
const courseCards = document.querySelectorAll(".course-card");

filterButtons.forEach(button => {
    button.addEventListener("click", () => {

        filterButtons.forEach(item =>
            item.classList.remove("active")
        );

        button.classList.add("active");

        const category = button.dataset.filter;

        courseCards.forEach(card => {
            const cardCategory = card.dataset.category;

            card.style.display =
                category === "all" || category === cardCategory
                    ? "block"
                    : "none";
        });
    });
});

// =====================================
// 3. ОБНОВЛЕНИЕ СТАТИСТИКИ
// =====================================

function updateDashboard() {

    document.getElementById("started-count").textContent =
        startedCourses.length;

    document.getElementById("lessons-count").textContent =
        completedLessons;

    document.getElementById("score-count").textContent =
        lastScore + "%";

    const progress = Math.round(completedLessons / 12 * 100);

    document.getElementById("learning-bar").style.width =
        progress + "%";

    document.getElementById("progress-percent").textContent =
        progress + "%";

    document.getElementById("lesson-description").textContent =
        completedLessons + " из 12 уроков завершено";

    const completedElement =
        document.getElementById("completed-courses");

    const scoreElement =
        document.getElementById("dashboard-score");

    const progressElement =
        document.getElementById("learning-progress");

    if (completedElement) {
        completedElement.textContent = startedCourses.length;
    }

    if (scoreElement) {
        scoreElement.textContent = lastScore + "%";
    }

    if (progressElement) {
        progressElement.textContent = progress + "%";
    }
}

// =====================================
// 4. ЗАПУСК КУРСА И ЕГО КВИЗА
// =====================================

function startCourse(name) {

    if (!startedCourses.includes(name)) {
        startedCourses.push(name);
    }

    localStorage.setItem(
        "startedCourses",
        JSON.stringify(startedCourses)
    );

    currentCourse = name;
    questions = quizBank[name];

    currentQuestion = 0;
    score = 0;
    selectedAnswer = null;
    answered = false;

    document.getElementById("quiz-course-name").textContent =
        name.toUpperCase() + " QUIZ";

    updateDashboard();
    showQuestion();

    document.getElementById("tests").scrollIntoView({
        behavior: "smooth"
    });
}

// =====================================
// 5. ЗАВЕРШЕНИЕ УРОКА
// =====================================

function completeLesson() {

    if (completedLessons >= 12) {
        alert("Все уроки завершены!");
        return;
    }

    completedLessons++;

    localStorage.setItem(
        "completedLessons",
        completedLessons
    );

    updateDashboard();
}

// =====================================
// 6. ДЕМО AI-ПОМОЩНИК
// =====================================

const explanations = {

    html: "HTML — язык гипертекстовой разметки. Он создаёт структуру веб-страницы.",

    css: "CSS — язык стилей. Он отвечает за внешний вид сайта.",

    javascript: "JavaScript добавляет сайту интерактивность.",

    git: "Git — система контроля версий.",

    docker: "Docker — платформа для запуска приложений в контейнерах.",

    ai: "Искусственный интеллект помогает компьютерам выполнять задачи, требующие анализа информации.",

    php: "PHP — серверный язык программирования.",

    mysql: "MySQL — система управления базами данных.",

    figma: "Figma — инструмент для создания дизайна интерфейсов."

};

function askAI() {

    const input = document.getElementById("ai-question");

    const question = input.value.trim().toLowerCase();

    const answerBox = document.getElementById("ai-answer");

    if (question === "") {
        answerBox.textContent = "Сначала напиши свой вопрос.";
        return;
    }

    let answer = "Попробуй спросить про HTML, CSS, JavaScript, Git, Docker, PHP, MySQL, AI или Figma.";

    for (const key in explanations) {
        if (question.includes(key)) {
            answer = explanations[key];
            break;
        }
    }

    answerBox.textContent = answer;
    input.value = "";
}

document.getElementById("ai-question").addEventListener(
    "keydown",
    function(event) {
        if (event.key === "Enter") {
            askAI();
        }
    }
);

// =====================================
// 7. КВИЗЫ ДЛЯ ВСЕХ КУРСОВ
// =====================================

const quizBank = {

    "Web Development": [

        {
            question: "Что означает HTML?",
            answers: [
                "Язык программирования",
                "Язык гипертекстовой разметки",
                "База данных",
                "Операционная система"
            ],
            correct: 1
        },

        {
            question: "Для чего используется CSS?",
            answers: [
                "Для создания дизайна сайта",
                "Для хранения информации",
                "Для создания базы данных",
                "Для запуска сервера"
            ],
            correct: 0
        },

        {
            question: "Что делает JavaScript?",
            answers: [
                "Создаёт изображения",
                "Форматирует диск",
                "Добавляет интерактивность",
                "Хранит файлы"
            ],
            correct: 2
        },

        {
            question: "Что такое Git?",
            answers: [
                "Браузер",
                "Контроль версий",
                "Язык разметки",
                "Графический редактор"
            ],
            correct: 1
        },

        {
            question: "Для чего нужен Docker?",
            answers: [
                "Для редактирования фото",
                "Для создания презентаций",
                "Для написания HTML",
                "Для запуска приложений в контейнерах"
            ],
            correct: 3
        }

    ],

    "Artificial Intelligence": [

        {
            question: "Что такое искусственный интеллект?",
            answers: [
                "Вид компьютера",
                "Технология выполнения интеллектуальных задач компьютером",
                "Операционная система",
                "Язык программирования"
            ],
            correct: 1
        },

        {
            question: "Что такое машинное обучение?",
            answers: [
                "Обучение компьютера на данных",
                "Ремонт компьютера",
                "Создание сайтов",
                "Редактирование видео"
            ],
            correct: 0
        },

        {
            question: "Что такое нейронная сеть?",
            answers: [
                "Компьютерная мышь",
                "База данных",
                "Модель, работающая по принципам нейронных связей",
                "Текстовый редактор"
            ],
            correct: 2
        },

        {
            question: "Для чего используют ChatGPT?",
            answers: [
                "Для охлаждения компьютера",
                "Для общения и работы с текстом",
                "Для зарядки телефона",
                "Для установки Windows"
            ],
            correct: 1
        },

        {
            question: "Что такое генеративный ИИ?",
            answers: [
                "Технология создания нового контента",
                "Антивирус",
                "Операционная система",
                "Тип клавиатуры"
            ],
            correct: 0
        }

    ],

    "UI/UX Design": [

        {
            question: "Что означает UI?",
            answers: [
                "User Interface",
                "Universal Internet",
                "User Information",
                "United Image"
            ],
            correct: 0
        },

        {
            question: "Что означает UX?",
            answers: [
                "Цвет сайта",
                "Пользовательский опыт",
                "Размер экрана",
                "Тип компьютера"
            ],
            correct: 1
        },

        {
            question: "Для чего нужна Figma?",
            answers: [
                "Для программирования серверов",
                "Для хранения баз данных",
                "Для создания дизайна интерфейсов",
                "Для установки приложений"
            ],
            correct: 2
        },

        {
            question: "Что такое прототип?",
            answers: [
                "Черновая модель будущего интерфейса",
                "Готовая база данных",
                "Антивирусная программа",
                "Язык программирования"
            ],
            correct: 0
        },

        {
            question: "Что важно для хорошего UX?",
            answers: [
                "Сложная навигация",
                "Много случайных цветов",
                "Удобство использования",
                "Мелкий текст"
            ],
            correct: 2
        }

    ],

    "Database & SQL": [

        {
            question: "Что такое база данных?",
            answers: [
                "Графический редактор",
                "Организованное хранилище информации",
                "Операционная система",
                "Браузер"
            ],
            correct: 1
        },

        {
            question: "Для чего используется SQL?",
            answers: [
                "Для работы с базами данных",
                "Для рисования",
                "Для монтажа видео",
                "Для создания презентаций"
            ],
            correct: 0
        },

        {
            question: "Что делает команда SELECT?",
            answers: [
                "Удаляет компьютер",
                "Создаёт изображение",
                "Получает данные из таблицы",
                "Выключает сервер"
            ],
            correct: 2
        },

        {
            question: "Что такое PRIMARY KEY?",
            answers: [
                "Главный цвет сайта",
                "Уникальный ключ записи в таблице",
                "Название браузера",
                "Пароль от Wi-Fi"
            ],
            correct: 1
        },

        {
            question: "Что такое MySQL?",
            answers: [
                "Система управления базами данных",
                "Язык дизайна",
                "Видеоредактор",
                "Социальная сеть"
            ],
            correct: 0
        }

    ]

};

// =====================================
// 8. ПЕРЕМЕННЫЕ ТЕСТА
// =====================================

let currentCourse = "Web Development";
let questions = quizBank[currentCourse];

let currentQuestion = 0;
let score = 0;
let selectedAnswer = null;
let answered = false;

// =====================================
// 9. ПОКАЗ ВОПРОСА
// =====================================

function showQuestion() {

    const question = questions[currentQuestion];

    document.getElementById("quiz-question").textContent =
        question.question;

    document.getElementById("quiz-number").textContent =
        String(currentQuestion + 1).padStart(2, "0") +
        " / " + String(questions.length).padStart(2, "0");

    document.getElementById("quiz-bar").style.width =
        (currentQuestion / questions.length * 100) + "%";

    const answersBox = document.getElementById("quiz-answers");

    answersBox.innerHTML = "";

    selectedAnswer = null;
    answered = false;

    document.getElementById("quiz-feedback").textContent =
        "Выбери один правильный ответ";

    const nextButton = document.getElementById("next-question");

    nextButton.disabled = true;
    nextButton.onclick = nextQuestion;
    nextButton.textContent = "Далее →";

    question.answers.forEach((answer, index) => {

        const button = document.createElement("button");

        button.className = "quiz-answer";
        button.textContent = answer;

        button.addEventListener("click", () => {
            selectAnswer(index, button);
        });

        answersBox.appendChild(button);

    });
}

// =====================================
// 10. ВЫБОР ОТВЕТА
// =====================================

function selectAnswer(index, button) {

    if (answered) return;

    selectedAnswer = index;

    document.querySelectorAll(".quiz-answer").forEach(item => {
        item.classList.remove("selected");
    });

    button.classList.add("selected");

    document.getElementById("next-question").disabled = false;
}

// =====================================
// 11. СЛЕДУЮЩИЙ ВОПРОС
// =====================================

function nextQuestion() {

    if (selectedAnswer === null || answered) return;

    answered = true;

    const correct = questions[currentQuestion].correct;

    if (selectedAnswer === correct) {
        score++;
    }

    document.querySelectorAll(".quiz-answer").forEach((button, index) => {

        button.disabled = true;

        if (index === correct) {
            button.classList.add("correct");
        }

        if (index === selectedAnswer && index !== correct) {
            button.classList.add("wrong");
        }

    });

    document.getElementById("quiz-feedback").textContent =
        selectedAnswer === correct
            ? "✓ Правильный ответ!"
            : "✗ Попробуй запомнить правильный ответ.";

    const nextButton = document.getElementById("next-question");

    nextButton.textContent =
        currentQuestion === questions.length - 1
            ? "Результат →"
            : "Следующий вопрос →";

    nextButton.onclick = continueQuiz;
}

function continueQuiz() {

    if (currentQuestion < questions.length - 1) {

        currentQuestion++;
        showQuestion();

    } else {

        finishQuiz();

    }
}

// =====================================
// 12. СОХРАНЕНИЕ РЕЗУЛЬТАТА
// =====================================

function finishQuiz() {

    const percent = Math.round(
        score / questions.length * 100
    );

    lastScore = percent;

    console.log("Отправка результата началась!");

    fetch("/eduverse/php/save_result.php", {

        method: "POST",

        credentials: "same-origin",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
    score: score,
    total: questions.length,
    course: currentCourse
})

    })

    .then(response => response.text())

    .then(text => {

        console.log("Ответ PHP:", text);

        const data = JSON.parse(text);

        if (data.success) {
            console.log("Результат сохранён в MySQL!");
        } else {
            console.error("Ошибка:", data.message);
        }

    })

    .catch(error => {
        console.error("Ошибка сохранения:", error);
    });

    localStorage.setItem("lastScore", lastScore);

    document.getElementById("quiz-question").textContent =
        "Тест завершён!";

    document.getElementById("quiz-answers").innerHTML =
        `<div class="quiz-answer correct">
            Курс: ${currentCourse}<br>
            Правильных ответов: ${score} из ${questions.length}
        </div>`;

    document.getElementById("quiz-bar").style.width = "100%";

    document.getElementById("quiz-number").textContent = "DONE";

    document.getElementById("quiz-feedback").textContent =
        "Твой результат: " + percent + "%";

    const nextButton = document.getElementById("next-question");

    nextButton.textContent = "Пройти заново";

    nextButton.onclick = restartQuiz;

    updateDashboard();
}

// =====================================
// 13. ПОВТОРНОЕ ПРОХОЖДЕНИЕ
// =====================================

function restartQuiz() {

    currentQuestion = 0;
    score = 0;

    showQuestion();
}

// =====================================
// 14. ЗАПУСК САЙТА
// =====================================

updateDashboard();
showQuestion();
