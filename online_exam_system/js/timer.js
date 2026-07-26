let time = 600; // 10 minutes

let timer = setInterval(function() {

    let minutes = Math.floor(time / 60);
    let seconds = time % 60;

    document.getElementById("timer").innerHTML =
        "⏱️ Time: " + minutes + ":" + (seconds < 10 ? "0" + seconds : seconds);

    time--;

    if (time < 0) {
        clearInterval(timer);
        alert("Time Up! Submitting exam...");
        document.querySelector("form").submit();
    }

}, 1000);