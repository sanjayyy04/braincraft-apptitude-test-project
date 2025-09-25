document.addEventListener("DOMContentLoaded", () => {
    const questionsElement = document.getElementById("question");
    const optionsContainer = document.getElementById("optionsContainer");
    const startPracticeBtn = document.getElementById("startPracticeBtn");
    const finishQuizBtn = document.getElementById("finishQuizBtn");
    const suggestionElement = document.getElementById("suggestion-element");
    const contactSection = document.getElementById('contact');
    const contactLink = document.querySelector('a[href="#contact"]');
    const nextQuestionBtn = document.createElement("button");
    const questionDiv = document.getElementById("question-div");
    const timerElement = document.createElement("div");
    let loginBtn = document.getElementById("loginBtn");
    let name = document.getElementById("name");

    // for user profile
    let user_img = document.getElementById("user_img");
    let pop_up = document.getElementById("pop-up");
    let close = document.getElementById("close");

    let currentQuestion = "";
    let currentOptions = [];
    let currentAnswer = "";
    let currentSuggestion = "";
    let attemptedQuestions = 0;
    let correctAnswers = 0;
    let wrongAnswers = 0;
    let questionNumber = 1;
    let totalTimeTaken = 0;
    // Add timer variables
    let timeLimit = 60; // 60 seconds per question
    let timer;
    let timeLeft;

    nextQuestionBtn.id = "nextQuestionBtn";
    nextQuestionBtn.innerText = "Next Question";
    nextQuestionBtn.style.display = "none";
    nextQuestionBtn.style.marginLeft = "10px";
    finishQuizBtn.parentNode.insertBefore(nextQuestionBtn, finishQuizBtn.nextSibling);

    questionDiv.style.width = "1114px";
    questionDiv.style.opacity = "0";
    questionDiv.style.margin = "0 auto";
    questionDiv.style.textAlign = "center";
    questionDiv.style.width = "0px";
    questionsElement.innerText = "Click 'Start Practicing' to Start Quize ." + "\n Do Your Best ";

    // Add timer display element
    timerElement.id = "timer";
    timerElement.style.fontSize = "20px";
    timerElement.style.marginBottom = "10px";
    questionDiv.insertBefore(timerElement, questionsElement);

    // \\\\\\\\\\\\\\\\\\\\\\\\\\\\\ for showing loginform after 10 secounds \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    if (name.innerText == "") {
        setTimeout(function () {
            window.location.href = "re-login.php";
            console.log(" set time is done");
        }, 10000);
        user_img.style.display = "none";
    }
    else {
        loginBtn.style.opacity = "0";
        user_img.style.display = "inline";
    }



    window.addEventListener('scroll', function () {
        const mainSection = document.getElementById('main');
        const contactSection = document.getElementById('contact');
        const homeLink = document.querySelector('a[href="#main"]');
        const contactLink = document.querySelector('a[href="#contact"]');



        // Get the positions of sections
        const mainRect = mainSection.getBoundingClientRect();
        const contactRect = contactSection.getBoundingClientRect();

        // Check main/home section
        if (mainRect.top <= 100 && mainRect.bottom >= window.innerHeight / 2) {
            homeLink.classList.add('active');
            contactLink.classList.remove('active');
        }
        // Check contact section
        else if (contactRect.top <= window.innerHeight / 2 && contactRect.bottom >= window.innerHeight / 2) {
            contactLink.classList.add('active');
            homeLink.classList.remove('active');
        }
        // Remove active class if no section is in view
        else {
            homeLink.classList.add('active');
            contactLink.classList.remove('active');
        }
    });

    // Timer implementation
    function startTimer() {
        timeLeft = timeLimit;
        updateTimerDisplay();

        timer = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();

            if (timeLeft <= 0) {
                clearInterval(timer);
                handleTimeUp();
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        timerElement.textContent = `Time Left: ${timeLeft}s`;
        if (timeLeft <= 10) {
            timerElement.style.color = "red";
        }
    }

    function handleTimeUp() {
        const optionButtons = document.querySelectorAll(".option-btn");
        optionButtons.forEach(btn => btn.disabled = true);
        showFeedback("Time's up! The correct answer was: " + currentAnswer);
        suggestionElement.innerText = currentSuggestion;
    }


    startPracticeBtn.addEventListener("click", () => {
        if (startPracticeBtn.innerText === "Start Practicing Today!") {
            // startPracticeBtn.innerText = "";
            finishQuizBtn.style.display = "block";
            nextQuestionBtn.style.display = "block";
            nextQuestionBtn.style.marginLeft = "180px";
            questionDiv.style.width = "1114px";
            questionDiv.style.opacity = "1";

            startTimer();

        }
        fetchQuestion();
    });

    function fetchQuestion() {
        clearInterval(timer); // Clear existing timer 
        fetch("https://aptitude-api.vercel.app/Random")
            .then(response => {
                if (!response.ok) {
                    throw new Error("Network response was not ok");
                }
                return response.json();
            })
            .then(data => {
                if (!data.question || !data.options || !data.answer) {
                    throw new Error("Invalid API response");
                }
                currentQuestion = data.question;
                currentOptions = data.options;
                currentAnswer = data.answer;
                currentSuggestion = data.explanation || "No suggestion available.";
                renderQuestion(currentQuestion, currentOptions);
                startTimer();
            })
            .catch(error => {
                console.error("Error fetching data:", error);
                questionsElement.innerText = "Failed to load the question. Please try again.";
            });
    }

    function renderQuestion(question, options) {
        questionsElement.innerText = `${questionNumber++}. ${question}`;
        optionsContainer.innerHTML = "";
        suggestionElement.innerText = ""; // Clear suggestion before rendering new question
        options.forEach((option, index) => {
            const optionButton = document.createElement("button");
            optionButton.textContent = `${String.fromCharCode(65 + index)}. ${option}`;
            optionButton.classList.add("option-btn");
            optionsContainer.appendChild(optionButton);
            optionButton.addEventListener("click", () => handleAnswer(option, optionButton));
        });
    }

    function handleAnswer(selectedOption, optionButton) {
        clearInterval(timer); // Stop the timer when answer is selected
        const timeTaken = timeLimit - timeLeft; // Calculate time taken for this question
        totalTimeTaken += timeTaken; // Add to total time

        attemptedQuestions++;
        const optionButtons = document.querySelectorAll(".option-btn");
        optionButtons.forEach(btn => (btn.disabled = true));

        if (selectedOption === currentAnswer) {
            correctAnswers++;
            optionButton.classList.add("correct");
        } else {
            wrongAnswers++;
            optionButton.classList.add("wrong");
            showFeedback(`Wrong! Correct Answer: ${currentAnswer}`);
        }

        suggestionElement.innerText = currentSuggestion;
    }
    function showFeedback(message) {
        const feedbackElement = document.createElement("div");
        feedbackElement.classList.add("feedback");
        feedbackElement.innerText = message;
        optionsContainer.appendChild(feedbackElement);
    }

    nextQuestionBtn.addEventListener("click", () => {
        //Remove feedback messages before loading next question
        const feedbackMessages = document.querySelectorAll(".feedback");
        feedbackMessages.forEach(message => message.remove());
        fetchQuestion();
    });

    finishQuizBtn.addEventListener("click", () => {
        clearInterval(timer);
        const averageTime = attemptedQuestions > 0 ?
            Math.round(totalTimeTaken / attemptedQuestions) : 0;

        // Hide question area
        questionDiv.style.display = "none";

        // Remove existing result div if present
        const oldResultDiv = document.getElementById("resultDiv");
        if (oldResultDiv) oldResultDiv.remove();

        // Create result container
        const resultDiv = document.createElement("div");
        resultDiv.id = "resultDiv";
        resultDiv.style.padding = "20px";
        resultDiv.style.backgroundColor = "#ffffffd4";
        resultDiv.style.borderRadius = "15px";
        resultDiv.style.boxShadow = "0 0 15px rgba(0,0,0,0.3)";
        resultDiv.style.textAlign = "center";
        resultDiv.style.margin = "20px auto";
        resultDiv.style.maxWidth = "600px";
        resultDiv.style.zIndex = "50";

        // Heading
        const heading = document.createElement("h2");
        heading.innerText = " Quiz Results! ";
        resultDiv.appendChild(heading);

        // Score details
        const details = document.createElement("p");
        details.innerHTML = `
        📝 Attempted: <strong>${attemptedQuestions}</strong><br>
        ✅ Correct  : <strong>${correctAnswers}</strong><br>
        ❌ Wrong    : <strong>${wrongAnswers}</strong><br>
        ⏰ Avg. Time: <strong>${averageTime} sec</strong>
    `;
        resultDiv.appendChild(details);

        // Progress bar
        const progressBar = document.createElement("div");
        progressBar.style.width = "100%";
        progressBar.style.backgroundColor = "#ddd";
        progressBar.style.borderRadius = "10px";
        progressBar.style.margin = "20px 0";
        progressBar.style.height = "30px";
        progressBar.style.overflow = "hidden";

        const progress = document.createElement("div");
        const percentCorrect = (correctAnswers / attemptedQuestions) * 100 || 0;
        progress.style.width = percentCorrect + "%";
        progress.style.height = "100%";
        progress.style.backgroundColor = "#28a745";
        progress.style.textAlign = "center";
        progress.style.color = "white";
        progress.style.lineHeight = "30px";
        progress.style.borderRadius = "10px 0 0 10px";
        progress.innerText = Math.round(percentCorrect) + "% Correct";

        progressBar.appendChild(progress);
        resultDiv.appendChild(progressBar);

        // Emoji performance reaction
        const emoji = document.createElement("div");
        emoji.style.fontSize = "50px";
        emoji.style.margin = "10px";
        if (percentCorrect >= 80) emoji.innerText = "🔥👏";
        else if (percentCorrect >= 50) emoji.innerText = "👍😊";
        else emoji.innerText = "😬 Try again!";
        resultDiv.appendChild(emoji);

        // Pie Chart
        const canvas = document.createElement("canvas");
        canvas.id = "resultChart";
        canvas.style.marginTop = "20px";
        resultDiv.appendChild(canvas);

        document.body.appendChild(resultDiv);

        // Load Chart.js if not already
        if (!window.Chart) {
            const script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/chart.js";
            script.onload = () => generateChart();
            document.head.appendChild(script);
        } else {
            generateChart();
        }

        function generateChart() {
            const ctx = document.getElementById('resultChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Correct', 'Wrong'],
                    datasets: [{
                        data: [correctAnswers, wrongAnswers],
                        backgroundColor: ['#28a745', '#dc3545'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        }
        // Ensure pop-up is in the DOM
        const popUp = document.getElementById("pop-up");
        if (popUp) {
            // Get or create user_details div inside pop-up
            let userDetails = document.querySelector(".user_details");
            if (!userDetails) {
                userDetails = document.createElement("div");
                userDetails.classList.add("user_details");
                popUp.appendChild(userDetails);
            }

            // Remove previous quiz analysis if it exists
            const oldAnalysis = document.getElementById("quizAnalysis");
            if (oldAnalysis) oldAnalysis.remove();

            // Create new analysis block
            const analysisDiv = document.createElement("div");
            analysisDiv.id = "quizAnalysis";
            analysisDiv.style.marginTop = "20px";
            analysisDiv.style.padding = "10px";
            analysisDiv.style.borderTop = "2px solid #04f704";
            analysisDiv.style.color = "black";

            const analysisHeading = document.createElement("h3");
            analysisHeading.innerText = "📊 Quiz Performance Summary";
            analysisDiv.appendChild(analysisHeading);

            const analysisDetails = document.createElement("p");
            analysisDetails.innerHTML = `
        Attempted: <strong>${attemptedQuestions}</strong><br>
        Correct: <strong>${correctAnswers}</strong><br>
        Wrong: <strong>${wrongAnswers}</strong><br>
        Avg. Time: <strong>${averageTime} sec</strong>
    `;
            analysisDiv.appendChild(analysisDetails);

            // Performance Emoji
            const analysisEmoji = document.createElement("div");
            analysisEmoji.style.fontSize = "40px";
            analysisEmoji.style.margin = "10px 0";
            if (percentCorrect >= 80) analysisEmoji.innerText = "";
            else if (percentCorrect >= 50) analysisEmoji.innerText = "";
            else analysisEmoji.innerText = "";

            analysisDiv.appendChild(analysisEmoji);

            // Append analysis block to user_details div
            userDetails.appendChild(analysisDiv);
        }

    });
    

    function resetQuiz() {
        attemptedQuestions = 0;
        correctAnswers = 0;
        wrongAnswers = 0;
        questionNumber = 1;
        totalTimeTaken = 0;
        clearInterval(timer);
        timerElement.textContent = "";
        startPracticeBtn.innerText = "Start Practicing Today!";
        questionsElement.innerText = "Click 'Start Practicing' to start quize again.";
        optionsContainer.innerHTML = "";
        suggestionElement.innerText = "";
        finishQuizBtn.style.display = "none";
        nextQuestionBtn.style.display = "none";
        questionDiv.style.opacity = "0";
        location.reload(true);
    }

    //\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\   for user profile \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

    user_img.addEventListener("click", function () {
        pop_up.style.display = "flex";

    });

    close.addEventListener("click", function () {
        pop_up.style.display = "none";
        user_img.style.display = "inline";
    });

    let logout = document.getElementById("logout");
    logout.addEventListener("click", function () {

        location.reload(true);
        location.reload(true);
        location.reload(true);
    });





});


// \\\\\\\\\\\\\\\\\\\\\ re-login page \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\




function toggleForm(formType) {
    const registerForm = document.getElementById('registerForm');
    const loginForm = document.getElementById('loginForm');
    const formTitle = document.getElementById('formTitle');

    const introp1 = document.getElementById('p1');
    const intros1 = document.getElementById('s1');
    if (formType === 'register') {
        registerForm.style.display = 'block';
        loginForm.style.display = 'none';

        intros1.textContent = 'Hello, Friends!';
        introp1.textContent = 'Enter your details and start jurney with us';
    } else {
        registerForm.style.display = 'none';
        loginForm.style.display = 'block';
        intros1.textContent = 'Welcome Back!';
        introp1.textContent = 'To keep connected with us please login with your info';

    }
}

// Show alert after successful registration
window.onload = function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('form') === 'login') {
        alert("Registration successful! Please login.");
    }
}


