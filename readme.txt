=== Admin Info Modal ===
Contributors: marcoscti
Tags: admin, dashboard, notice, modal, info
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==

O **Admin Info Modal** é uma ferramenta simples e eficaz para exibir comunicados importantes, avisos de manutenção ou instruções internas diretamente no painel administrativo do WordPress.

Diferente dos tradicionais "admin notices" que podem se perder em meio a outros alertas, este plugin utiliza um modal centralizado que garante que a mensagem seja visualizada pelos administradores do site.

= Principais Recursos =
* **Editor de Conteúdo:** Utilize o editor visual (TinyMCE) para criar mensagens ricas com imagens, links e formatação.
* **Toggle Switch:** Ative ou desative a exibição do modal instantaneamente nas configurações com um interruptor moderno.
* **Foco Administrativo:** O modal só é visível para usuários com permissão de gerenciar opções (`manage_options`).
* **Resumo de Assets:** Carrega scripts e estilos apenas quando necessário no backend.

== Installation ==

1. Faça o upload da pasta `admin-info-modal` para o diretório `/wp-content/plugins/`.
2. Ative o plugin através do menu 'Plugins' no WordPress.
3. Acesse **Configurações > Admin Info Modal** para definir sua mensagem e ativar o modal.

== Frequently Asked Questions ==

= O modal aparece para visitantes do site? =
Não. O plugin foi desenvolvido exclusivamente para o painel administrativo (`/wp-admin/`).

= Como faço para o modal parar de aparecer? =
O botão "Entendi" fecha o modal. O plugin utiliza cookies para persistir o fechamento. Ao atualizar as configurações no painel, o estado é resetado para que a nova mensagem seja exibida novamente.

= Posso usar HTML no conteúdo? =
Sim, o campo de configuração utiliza o editor padrão do WordPress, permitindo formatação completa.

== Changelog ==

= 1.0.0 =
* Lançamento inicial.
* Suporte a editor visual (wp_editor).
* Implementação de toggle switch para ativação global.
* Lógica de limpeza de cookie ao salvar configurações.

== Upgrade Notice ==

= 1.0.0 =
Versão inicial estável disponível para uso.