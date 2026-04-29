<?php
// Importar las clases de PHPMailer al espacio de nombres global
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Requerir los archivos de la librería (Ajusta la ruta según dónde guardaste la carpeta)
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
//send mail transfer protocol//
    
//se utiliza para el envio de informacion se iguala a post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
//del html solo llama el name
    $nombre = $_POST["nombre"]; //captura la info que se ingrese 
    $correo_remitente = $_POST["correo"];
    $mensaje = $_POST["mensaje"];

    // Crear una nueva instancia de PHPMailer es como crear una copia
    $mail = new PHPMailer(true);

    try {
        // =======================================================
        // 1. CONFIGURACIÓN DEL SERVIDOR SMTP
        // =======================================================
        
        $mail->isSMTP();                                // Indicar que usaremos SMTP
        $mail->Host       = 'smtp.gmail.com';           // Servidor SMTP (Ej: Gmail) se puede cambiar la parte de gmail por otra palabra
        $mail->SMTPAuth   = true;                       // Habilitar autenticación SMTP
        $mail->Username   = 'fernanflo.hptmail@gmail.com';       // Tu correo completo de verdad
        $mail->Password   = 'pptzvjppljmliurl'; // Contraseña de aplicación (No la normal) poner mi contraseña real
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Encriptación TLS
        $mail->Port       = 587;                        // Puerto TCP para TLS.Se puede ver el puerto del servidor smt en google o prgeuntabdo a la empresa

        // =======================================================
        // 2. CONFIGURACIÓN DEL MENSAJE (REMITENTE Y DESTINATARIO)
        // =======================================================
        // Quién envía el correo (Para Gmail, suele forzar tu propio correo)
        //la idea es poner correo diferentes
        $mail->setFrom('fernanflo.hptmail@gmail.com', 'Sistema Web'); 
        
        // A dónde debe llegar el correo (Puede ser el mismo o el del administrador)
        $mail->addAddress('fernanflo.hptmail@gmail.com', 'Administrador'); 
        
        // A dónde responder (El correo que el cliente puso en el formulario)
        $mail->addReplyTo($correo_remitente, $nombre);

        // =======================================================
        // 3. CONTENIDO DEL CORREO
        // =======================================================
        $mail->isHTML(true); // Permitir etiquetas HTML en el mensaje
        $mail->Subject = 'Correo desde la Web'; // Asunto del correo
        
        // Cuerpo del mensaje con HTML
        $mail->Body    = "
            <h3>Has recibido un nuevo mensaje</h3>
            <p><strong>Nombre:</strong> {$nombre}</p>
            <p><strong>Correo:</strong> {$correo_remitente}</p>
            <p><strong>Mensaje:</strong><br>{$mensaje}</p>
        ";
        //strong tecnica de posicionamiento para que en el buscador aparezca primero es con el tiempo
        //es una busqueda especifica no es al instante influye segun cuantas veces hagan click
        
        // Versión en texto plano para clientes de correo muy antiguos 
        $mail->AltBody = "Nombre: {$nombre}\nCorreo: {$correo_remitente}\nMensaje: {$mensaje}";

        // /n para salto de linea

        // Enviar el correo
        $mail->send();
        echo '¡El mensaje ha sido enviado exitosamente con PHPMailer!';
        
    } catch (Exception $e) {
        echo "El mensaje no se pudo enviar. Error de PHPMailer: {$mail->ErrorInfo}";
    }
}
?>