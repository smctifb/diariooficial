<?php

class FileUpload {

    public $targetUpload = "uploads/";

    /**
     * Efetua o upload do arquivo
     * @param string $file
     * @param type $folder
     * @param type $id
     * @param type $filename
     * @return boolean
     */
    public function upload($file, $folder, $id, $filename, $append = false) {
        try {
            if (!is_dir($this->targetUpload)) {
                mkdir($this->targetUpload, 0777);
            }
            if (!is_dir($this->targetUpload . $folder . "/")) {
                mkdir($this->targetUpload . $folder . "/", 0777);
            }
            if (!is_dir($this->targetUpload . $folder . "/" . $id . "/")) {
                mkdir($this->targetUpload . $folder . "/" . $id . "/", 0777);
            }

            $targetDir = $this->targetUpload . $folder . "/" . $id;
            $targetFile = $this->targetUpload . $folder . "/" . $id . "/" . $filename;
            
            if ($append) {
                $totalChunks = $_POST['chunkCount'];
                $index = $_POST['chunkIndex'];

                if ($totalChunks > 1) {
                    $targetFile .= '_' . str_pad($index, 4, '0', STR_PAD_LEFT);
                }
                if (move_uploaded_file($file, $targetFile)) {
                    $chunks = glob("{$targetDir}/{$filename}_*");
                    $allChunksUploaded = $totalChunks > 1 && count($chunks) == $totalChunks;
                    if ($allChunksUploaded) {
                        $outFile = $this->targetUpload . $folder . "/" . $id . "/" . $filename;
                        $this->combineChunks($chunks, $outFile);
                    }
                }
            } else {
                if (move_uploaded_file($file, $targetFile)) {
                    return true;
                } else {
                    return false;
                }
            }
        } catch (Exception $ex) {
            $error = array(
                "status" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "upload",
                    "type" => "upload"
                )
            );
            
            __loadCMS("ErrorLogCtrl");
            $errorLogCtrl = new ErrorLogCtrl();
            $errorLogCtrl->register($error, "FileUpload", 'upload');
            return false;
        }
    }

    
    /**
     * Exclui um arquivo e seus chunks (se existirem)
     * @param string $folder
     * @param int $id
     * @param string $filename
     * @return boolean
     */
    public function deleteFile($folder, $id, $filename) {
        try {
            
            $targetDir = $this->targetUpload . $folder . "/" . $id;
            $targetFile = $targetDir . "/" . $filename;

            if (file_exists($targetFile)) {
                if (!unlink($targetFile)) {
                    return false;
                } 
            }
            $chunks = glob("{$targetDir}/{$filename}_*");
            foreach ($chunks as $chunk) {
                if (file_exists($chunk)) {
                    unlink($chunk);
                }
            }
            if (is_dir($targetDir) && count(glob($targetDir . "/*")) === 0) {
                rmdir($targetDir);
            }

            return true;
        } catch (Exception $ex) {
            $error = array(
                "status" => false,
                "error" => array(
                    "message" => $ex->getMessage(),
                    "parameter_name" => "delete",
                    "type" => "delete"
                )
            );

            __loadCMS("ErrorLogCtrl");
            $errorLogCtrl = new ErrorLogCtrl();
            $errorLogCtrl->register($error, "FileDelete", 'delete');
            return false;
        }
    }

    
    private function combineChunks($chunks, $targetFile) {
        $handle = fopen($targetFile, 'a+');

        foreach ($chunks as $file) {
            fwrite($handle, file_get_contents($file));
        }
        foreach ($chunks as $file) {
            @unlink($file);
        }
        fclose($handle);
    }


    public function imageResize($folder, $id, $filename, $newwidth , $newheight) {
        try {
            $targetFile = $this->targetUpload . $folder . "/" . $id . "/" . $filename;

            if (file_exists($targetFile)) {
                list($width, $height) = getimagesize($targetFile);            
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefrompng($targetFile);
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

                imagejpeg($thumb, $targetFile);
                imagedestroy($thumb);
                
                return true;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            return false;
        }
    }


    public function getExtensionFromBase64(string $base64){
        $splited = explode(',', substr($base64, 5), 2);
        $mime = $splited[0];
        $data = $splited[1];
        $mimeSplitWithoutBase64 = explode(';', $mime, 2);
        $mimeSplit = explode('/', $mimeSplitWithoutBase64[0], 2);
        if(count($mimeSplit) == 2){
            $extension = $mimeSplit[1];
        }
        return $extension;
    }


}
