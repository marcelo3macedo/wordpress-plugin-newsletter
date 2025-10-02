<?php
class VA_Newsletter_Shortcode {

    public static function render_shortcode( $atts ) {
        $logo_url = 'https://professoraantenada.com.br/wp-content/uploads/2025/01/cropped-Logo-150x150.png';
        $message_text = 'Se inscreva para receber novidades! A Professora Antenada envia atividades inovadoras, jogos pedagógicos e ferramentas digitais para transformar sua sala de aula.';
        
        $border_color = 'border-gray-100'; 
        $text_color = 'text-slate-700';

        ob_start();
        ?>
        
        <section id="va-newsletter-shortcode" class="container mx-auto px-4 py-12">
            <div class="border <?php echo esc_attr($border_color); ?> rounded-lg p-6 bg-white shadow-lg text-center">
            
                <div class="mb-4">
                    <img src="<?php echo esc_url($logo_url); ?>" 
                        alt="Logo Professora Antenada" 
                        class="h-20 w-auto mx-auto object-contain" />
                </div>

                <h3 class="text-xl font-bold text-indigo-600 mb-2">
                    Se inscreva para receber novidades
                </h3>
                <p class="text-sm text-slate-600 mb-6 italic">
                    <?php echo esc_html($message_text); ?>
                </p>

                <form id="va-newsletter-form" class="max-w-md mx-auto mb-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                        <input type="email" id="newsletter-email" name="email" placeholder="Seu melhor e-mail" required
                            class="flex-grow px-4 py-2 mb-4 border border-indigo-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-shadow duration-200">
                        
                        <button type="submit" id="newsletter-submit-btn"
                            class="px-6 py-2 font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors duration-200 shadow-md">
                            Inscrever
                        </button>
                    </div>
                    <p id="newsletter-message" class="mt-3 text-sm font-semibold"></p>
                </form>
            </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('va-newsletter-form');
            const emailInput = document.getElementById('newsletter-email');
            const messageP = document.getElementById('newsletter-message');
            const submitBtn = document.getElementById('newsletter-submit-btn');

            if (!form) return;

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                messageP.textContent = '';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Enviando...';
                
                const email = emailInput.value;
                const apiUrl = '<?php echo esc_url_raw( rest_url( 'va-newsletter/v1/subscribe' ) ); ?>';

                try {
                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ email: email }),
                    });

                    const data = await response.json();
                    
                    if (response.ok) {
                        messageP.textContent = data.message;
                        messageP.classList.remove('text-red-600');
                        messageP.classList.add('text-green-600');
                        emailInput.value = '';
                    } else if (response.status === 429) {
                         messageP.textContent = data.message || 'Tentativa de inscrição muito rápida. Por favor, aguarde.';
                         messageP.classList.remove('text-green-600');
                         messageP.classList.add('text-red-600');
                    } else {
                        messageP.textContent = data.message || 'Erro inesperado. Tente novamente.';
                        messageP.classList.remove('text-green-600');
                        messageP.classList.add('text-red-600');
                    }

                } catch (error) {
                    messageP.textContent = 'Erro de conexão. Verifique sua rede.';
                    messageP.classList.remove('text-green-600');
                    messageP.classList.add('text-red-600');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Inscrever';
                }
            });
        });
        </script>

        <?php
        return ob_get_clean();
    }
}