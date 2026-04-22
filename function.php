// --- 1. Redirecionamento de Login ---
/**
 * Redireciona usuários não logados para a página de login,
 * permitindo o acesso às páginas /login e /password-reset.
 */
function redirecionar_para_login_corrigido() {
    
    // 1. Se o usuário JÁ ESTIVER logado, não faz nada.
    if (is_user_logged_in()) {
        return;
    }

    // 2. Define as páginas que usuários NÃO LOGADOS podem acessar.
    // Adicione outros slugs aqui se você tiver uma página de 'registro', por exemplo.
    $paginas_permitidas = array(
        'login',          // O slug da sua página de login
        'password-reset'  // O slug da sua página de "esqueci a senha"
    );

    // 3. A REGRA PRINCIPAL:
    // Se a página atual NÃO ESTIVER na lista de páginas permitidas...
    // ENTÃO, redirecione.
    if (!is_page($paginas_permitidas)) {
        
        wp_redirect(home_url('/login')); // Redireciona para a página de login
        exit;
    }
}
add_action('template_redirect', 'redirecionar_para_login_corrigido');


// --- 2. Slug UUID Automático ---
/**
 * Define automaticamente o slug (post_name) como um UUID na primeira vez que o post é salvo.
 * Aplica-se apenas a novos posts do tipo 'post'.
 */
function gm_set_post_slug_to_uuid( $post_id, $post, $update ) {
    
    // 1. Só queremos aplicar isso a posts do tipo 'post'
    //    Se quiser para 'page' (páginas), adicione: || $post->post_type == 'page'
    if ( $post->post_type != 'post' ) {
        return;
    }

    // 2. Só queremos que isso rode na *primeira* vez que o post é criado
    //    Não queremos mudar a URL toda vez que o post for atualizado
    if ( $update ) {
        return;
    }

    // 3. Verificamos se o slug está vazio ou é apenas um número (como um rascunho automático)
    if ( empty($post->post_name) || is_numeric($post->post_name) || $post->post_status == 'auto-draft' ) {
        
        // Gera o UUID v4
        $uuid_slug = wp_generate_uuid4();

        // Remove esta ação temporariamente para evitar um loop infinito
        remove_action( 'save_post', 'gm_set_post_slug_to_uuid', 10, 3 );

        // Atualiza o post com o novo slug (post_name)
        wp_update_post( array(
            'ID'        => $post_id,
            'post_name' => $uuid_slug
        ) );

        // Adiciona a ação de volta
        add_action( 'save_post', 'gm_set_post_slug_to_uuid', 10, 3 );
    }
}
add_action( 'save_post', 'gm_set_post_slug_to_uuid', 10, 3 );