<?php
function data_correcting($word){
    $word=htmlspecialchars($word);
    $word=trim($word);
    $word=stripslashes($word);
    return $word;
}
?>