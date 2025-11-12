<?php
if(isset($_FILES['voice'])){
    $targetDir = "voices/";
    if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $targetFile = $targetDir . basename($_FILES["voice"]["name"]);

    if(move_uploaded_file($_FILES["voice"]["tmp_name"], $targetFile)){
        // Automatically play the audio file on server-side (if speaker connected)
        echo '<audio src="'.$targetFile.'" autoplay></audio>';
    } else {
        echo "Error uploading file.";
    }
} else {
    echo "No file received.";
}
?>
