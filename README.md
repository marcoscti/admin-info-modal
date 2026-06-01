# Admin Info Modal for WordPress

!WordPress Version
!License

Exiba avisos e comunicados importantes de forma profissional dentro do painel administrativo do WordPress.

## 🚀 Recursos

- 📢 **Destaque Garantido**: Substitui notices discretos por um modal centralizado que exige atenção.
- 📝 **Editor Rich Text**: Suporte total ao editor clássico do WordPress para formatar sua mensagem.
- 🎚️ **Toggle Switch**: Interface moderna com interruptor para ligar/desligar o aviso sem recarregar a página manualmente.
- 🛡️ **Segurança**: Exibição restrita a usuários com capacidade `manage_options`.
- ⚡ **Otimizado**: CSS e JS injetados apenas no ambiente administrativo.

## 📦 Instalação

1. Clone ou baixe este repositório:
   ```bash
   git clone https://github.com/marcoscti/admin-info-modal.git
   ```
2. Mova a pasta para `wp-content/plugins/`.
3. Ative o plugin no painel administrativo.
4. Configure o texto em **Configurações > Admin Info Modal**.

## ⚙️ Funcionamento

O plugin utiliza a API de Settings do WordPress para gerenciar o conteúdo e o estado de ativação. 

- **Lógica de Persistência**: Ao clicar em "Entendi", um cookie é gerado via JavaScript.
- **Reset Automático**: Sempre que você salva uma nova mensagem, o plugin tenta invalidar o cookie anterior via PHP, garantindo que todos os administradores vejam a atualização no próximo carregamento.
- **UI Dinâmica**: O toggle de ativação submete o formulário automaticamente ao ser alterado.

## 📄 Licença

Este projeto está licenciado sob a GPL-2.0+.

---
Desenvolvido por Marcos Cordeiro