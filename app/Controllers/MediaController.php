<?php

namespace App\Controllers;

class MediaController extends BaseController
{
    /**
     * Phục vụ các file media từ thư mục uploads
     * 
     * @param string $folder Thư mục con trong uploads (ví dụ: chapters, manga)
     * @param string $filename Tên file cần truy cập
     * @return \CodeIgniter\HTTP\Response
     */
    public function serve($folder, $filename = null)
    {
        // Nếu không có filename, tức là $folder chính là filename và thư mục là "chapters" (mặc định)
        if ($filename === null) {
            $filename = $folder;
            $folder = 'chapters';
        }
        
        // Tạo đường dẫn đầy đủ đến file
        $path = ROOTPATH . 'public/uploads/' . $folder . '/' . $filename;
        
        // Kiểm tra file có tồn tại không
        if (!file_exists($path)) {
            log_message('error', 'File not found: ' . $path);
            return $this->response->setStatusCode(404, 'File not found');
        }
        
        // Xác định MIME type của file
        $mime = mime_content_type($path);
        if (!$mime) {
            $mime = 'application/octet-stream';
        }
        
        // Trả về nội dung file với header phù hợp
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody(file_get_contents($path));
    }
}