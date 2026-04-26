# Math-X Exercise Creator

Gerador de exercícios de matemática simples em Laravel.

## ✨ Funcionalidades
- Seleção de operações: soma, subtração, multiplicação e divisão.
- Definição de intervalo de números (mínimo e máximo).
- Escolha da quantidade de exercícios (entre 5 e 50).
- Geração automática de exercícios com soluções.
- Exportação em arquivo `.txt`.
- Impressão direta dos exercícios.## 📸 Capturas de tela

## 📂 Estrutura principal
- **MainController.php** → responsável por gerar, imprimir e exportar os exercícios.
- **Views**:
  - `home.blade.php` → tela inicial para selecionar opções.
  - `operations.blade.php` → exibe os exercícios gerados.

### Tela inicial
![Tela inicial do Math-X](public/assets/images/tela1.png)

### Exercícios gerados
![Exercícios gerados](public/assets/images/tela2.png)

### Exportação de soluções
![Exportação de soluções](public/assets/images/tela3.png)





## 🛠️ Instalação
1. Clone o repositório:
   ```bash
   git clone https://github.com/seuusuario/math-x.git