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

    let loginbtn  = document.getElementById("loginBtn").style.color= "red";
    let name  = document.getElementById("name").style.color= "red";

    if(name.value == ""){
        // document.getElementById("loginBtn").disabled = true;
        }
        else{
            // document.getElementById("loginBtn").disabled = false;

        }
          
  
    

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

    setTimeout(function() {
        console.log(" set time is done");
    }, 4000);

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
        clearInterval(timer); // Stop the timer when quiz is finished
        const averageTime = attemptedQuestions > 0 ?
            Math.round(totalTimeTaken / attemptedQuestions) : 0;

        alert(`Quiz Finished!\n
            Questions Attempted: ${attemptedQuestions}\n
            Correct Answers: ${correctAnswers}\n
            Wrong Answers: ${wrongAnswers}\n
            Average Time per Question: ${averageTime} seconds`);

        startPracticeBtn.innerText = "Start Practice Again";
        resetQuiz();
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
    }


    // for user profile
    user_img.addEventListener("click", function () {

        pop_up.style.display = "flex";

    });

    close.addEventListener("click", function () {
        pop_up.style.display = "none";
        user_img.style.display = "inline";
    });

});

 
