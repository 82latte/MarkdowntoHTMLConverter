<?php

require 'vendor/autoload.php';
class FileConverter{
    public $argv;
    public $command;
    public $fileInput;
    public $fileOutput;
    
    function __construct($argv) {
        $this->argv = $argv;
        $this->command = $argv[1];
        $this->fileInput = $argv[2];
        $this->fileOutput = $argv[3];
    }
    
    private function commandCheck(){
        if ($this->command === "markdown"){
            return true;
        } else {
            echo"コマンドが見つかりません".PHP_EOL;
            return false;
        }
    }

    private function isMd ($fileName){
        $extension = mb_substr($fileName, -3);
        if ($extension !== ".md") {
            return false;
        }   return true;
    }

    private function isHtml($fileName){
        $extension = mb_substr($fileName, -5);
        if ($extension !== ".html") {
            return false;
        } return true;
    }

    private function isExtension($file,$files){
        $num = array_search($file,$files);
        if ($num === 0){
            $checked = $this->isMd($file); 
        } elseif ($num === 1){
            $checked = $this->isHtml($file);
            }
        if($checked) return true;
        else {
            echo "Error ". $file. " の拡張子が誤っています。".PHP_EOL;
            }
        }
    private function extensionCheck(){
        $files = array($this->fileInput,$this->fileOutput);
        $checkedFile = array();
        foreach($files as $value){
            array_push($checkedFile,$this->isExtension($value,$files));
        }
        return !in_array(false,$checkedFile,true);
    }

    private function existCheck(){
            $existFile = file_exists($this->fileInput);
        if ($existFile){  //ファイルがある時
            $content = file_get_contents($this->fileInput); 
            if ($content === ""){ //ファイルの中に文字列が存在しないとき
                echo "Error :読み込み元のファイルの中身が空です。 ".PHP_EOL;
                return false;
            }
            return true;
        } else { //ファイルがない時
            echo "Error : 読み込み元のファイルが存在しません。" .PHP_EOL;
            return false;
        }
    }
    public function inputCheck(){
        return  ($this->commandCheck() && $this->extensionCheck() && $this->existCheck())? true : false;
    }

    public function fileConbert(){
        // Composerのオートローダーを読み込む
        $markdownContent = file_get_contents($this->fileInput);
        // Parsedownクラスのインスタンスを作成
        $parsedown = new Parsedown();
        $parsedown->setSafeMode(true);
        // マークダウンをHTMLに変換
        $htmlContent = $parsedown->text($markdownContent);
        file_put_contents($this->fileOutput, $htmlContent);
        echo "処理完了".PHP_EOL;
        return $this->fileOutput;
    }
}







if ($argc=== 4){
    $convertData = new FileConverter($argv);
    if ($convertData ->inputCheck()){
        $convertData->fileConbert();
    }
    } else {
    echo "Error : 引数の数が誤っています。".PHP_EOL;
}