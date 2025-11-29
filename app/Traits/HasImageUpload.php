<?php
namespace App\Traits;
use Illuminate\Support\Facades\Storage;

trait HasImageUpload
{

   public function UploadImage($file,$path,$oldImageFile = null)  {
            if ($oldImageFile) {
            $this->deleteImage($path, $oldImageFile);
        }
        $newFileName = $file->store($path, 'public'); 

        return $newFileName;
    }

        public function DeleteImage($file,$path)  {
            $fullPath=$path.'/'.$file;
                if (Storage::disk('public')->exists($fullPath)) {
            return Storage::disk('public')->delete($fullPath);
        }
        return false;
    }
}




















?>