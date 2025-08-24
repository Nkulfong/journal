// Étape 1 : Créer une nouvelle route dans le fichier routes/web.php
// Ouvrez le fichier 'routes/web.php' à la racine de votre projet
// et ajoutez la ligne suivante.
// Cette route va lier l'URL '/contact' à une méthode de votre contrôleur.

Route::post('/contact', [ContactController::class, 'handleForm'])->name('contact.submit');


// Étape 2 : Créer un nouveau contrôleur pour gérer le formulaire
// Vous pouvez générer ce fichier en exécutant la commande suivante dans votre terminal :
// php artisan make:controller ContactController
// Puis, remplacez le contenu du fichier 'app/Http/Controllers/ContactController.php' par ce code :
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class ContactController extends Controller
{
    // C'est la méthode qui sera appelée par la route
    public function handleForm(Request $request)
    {
        // La méthode `validate` de Laravel est plus sûre et plus propre pour valider les données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $response = [
            'success' => false,
            'message' => ''
        ];

        // Crée une nouvelle instance de PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Assurez-vous d'avoir PHPMailer installé via Composer :
            // composer require phpmailer/phpmailer
            // La ligne `require '../vendor/autoload.php';` n'est plus nécessaire
            // car Laravel gère l'autoloading automatiquement.

            // Configuration du serveur SMTP
            $mail->isSMTP();
            $mail->Host = 'live.smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = 'smtp@mailtrap.io';
            $mail->Password = '136207542c9dfb42d57fc925d173504b';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Destinataires
            $mail->setFrom('nkulfong@crea-itvity.com', 'Nkulfong');
            $mail->addAddress('danielzambo19@gmail.com');

            // Contenu de l'e-mail
            $mail->isHTML(false);
            $mail->Subject = "Nouveau message de contact de: {$validated['name']}";
            $mail->Body = "Nom: {$validated['name']}\n"
                        . "Email: {$validated['email']}\n"
                        . "Message:\n{$validated['message']}";

            $mail->send();

            $response['success'] = true;
            $response['message'] = 'Message envoyé avec succès.';
        } catch (Exception $e) {
            $response['message'] = "Échec de l'envoi du message. Erreur: {$mail->ErrorInfo}";
        }

        // Retourne la réponse en JSON
        return response()->json($response);
    }
}
```html
<!-- Étape 3 : Mettre à jour votre fichier de vue (la partie JavaScript) -->
<!-- Remplacez le bloc <script> existant dans votre fichier Blade par ce code -->

<script>
    // Le script JavaScript se trouve ici
    document.getElementById('contactForm').addEventListener('submit', async function(event) {
        // Empêche l'envoi standard du formulaire (rechargement de la page)
        event.preventDefault();

        const form = event.target;
        const statusDiv = document.getElementById('messageStatus');
        statusDiv.textContent = 'Envoi en cours...';
        statusDiv.className = 'mt-4 text-center text-gray-500';

        // Récupère les données du formulaire
        const formData = new FormData(form);

        try {
            // Modifiez l'URL de la requête pour qu'elle pointe vers la route Laravel
            // '{{ route('contact.submit') }}' est une fonction de Laravel qui génère l'URL correcte de la route.
            const response = await fetch('{{ route('contact.submit') }}', {
                method: 'POST',
                body: formData,
                // Ajoutez le jeton CSRF de Laravel pour des raisons de sécurité
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            // Gère la réponse du serveur
            if (!response.ok) {
                // Si la réponse n'est pas OK, c'est peut-être une erreur de validation ou une autre erreur du serveur
                const errorData = await response.json();
                statusDiv.textContent = `Erreur : ${errorData.message || 'La requête a échoué.'}`;
                statusDiv.className = 'mt-4 text-center text-red-600 font-medium';
                console.error('Erreur de soumission du formulaire:', errorData);
                return;
            }

            const result = await response.json();

            if (result.success) {
                statusDiv.textContent = 'Message envoyé avec succès !';
                statusDiv.className = 'mt-4 text-center text-emerald-600 font-medium';
                form.reset(); // Réinitialise le formulaire après succès
            } else {
                statusDiv.textContent = `Erreur : ${result.message}`;
                statusDiv.className = 'mt-4 text-center text-red-600 font-medium';
            }
        } catch (error) {
            console.error('Erreur de soumission du formulaire:', error);
            statusDiv.textContent = 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.';
            statusDiv.className = 'mt-4 text-center text-red-600 font-medium';
        }
    });
</script>
