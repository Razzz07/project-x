<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Smart Bell Voice Command</title>
</head>
<body>
<h2>Smart Bell Voice Command</h2>
<button id="startBtn">Start Listening</button>
<p id="commandText">Command: <span id="cmd"></span></p>

<script>
// Check if browser supports SpeechRecognition
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
if(!SpeechRecognition){
    alert("Your browser does not support voice recognition!");
} else {
    const recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    recognition.continuous = false;
    recognition.interimResults = false;

    document.getElementById('startBtn').onclick = () => {
        recognition.start();
    };

    recognition.onresult = (event) => {
        const command = event.results[0][0].transcript.toLowerCase();
        document.getElementById('cmd').innerText = command;

        // Simple commands
        if(command.includes('ring bell')){
            playBell();
        } else if(command.includes('stop')){
            alert('Stopping actions');
        } else {
            alert('Command not recognized!');
        }
    };

    recognition.onerror = (event) => {
        console.log('Error: ', event.error);
    };
}

// Function to play bell
function playBell(){
    const audio = new Audio('bell.mp3'); // place bell.mp3 in same folder
    audio.play();
}
</script>
</body>
</html>
