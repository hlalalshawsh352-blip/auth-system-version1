<?php
// app/core/Controller.php

class Controller
{
    /**
     * تحميل ملفات الـ Views
     *
     * @param string $view اسم ملف الـ view
     * @param array $data البيانات المرسلة للـ view
     * @param string $path 
     * @return void
     */

    /**
     * إعادة توجيه المستخدم
     *
     * @param string $path
     * @return void
     */
    protected function redirect($path)
    {
        header("Location: $path");
        exit;
    }

    protected function view(string $view, array $data = []): void
    {
        // تحويل عناصر المصفوفة إلى متغيرات
        // مثال:
        // ['title' => 'Login']
        // تصبح:
        // $title = 'Login'
        extract($data);

        // إنشاء المسار الكامل للـ View
        $viewPath = "../app/views/" . $view . ".php";

        // التحقق هل الملف موجود
        if (file_exists($viewPath)) {

            // تحميل ملف الـ View
            require_once $viewPath;
        } else {

            // إيقاف التنفيذ وإظهار رسالة خطأ واضحة
            die("View '{$view}' not found.");
        }
    }
}
