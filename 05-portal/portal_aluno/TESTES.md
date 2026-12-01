# Portal do Aluno | Registro dos testes

Execução em 01/12/2026 com PHP 8.4.28, requisições HTTP e um cliente que conserva o cookie de sessão entre páginas.

| Cenário | Resultado observado |
|---|---|
| Abrir o resultado antes de cadastrar | A página informou que não havia aluno cadastrado na sessão. |
| Enviar nome vazio | O formulário reabriu com a mensagem de nome obrigatório. |
| Enviar e-mail inválido | A mensagem de e-mail inválido apareceu. O nome Ana Souza e a idade 22 permaneceram nos campos. |
| Enviar idade zero | O formulário informou que a idade deve ser inteira e maior que zero. |
| Abrir o cadastro outra vez após erro | A mensagem temporária já havia sido consumida. |
| Cadastrar Ana Souza com e-mail válido e idade 22 | O servidor redirecionou para o resultado e exibiu a confirmação. |
| Atualizar a página de resultado | O nome continuou disponível e a confirmação desapareceu. |
| Cadastrar o nome literal `<b>Ana</b>` | O HTML retornado continha o texto escapado `&lt;b&gt;Ana&lt;/b&gt;`. |
| Encerrar sessão e consultar os dados | O resultado voltou a informar que não havia aluno cadastrado. |
| Acessar o processamento por GET | O servidor redirecionou para o formulário. |

## Perguntas para a apresentação

1. **Por que iniciar a sessão e redirecionar antes do HTML?** O PHP precisa enviar o cookie e o cabeçalho HTTP Location antes do corpo da resposta.
2. **Por que reutilizar componentes?** Todas as páginas incluem o mesmo menu, cabeçalho e rodapé. Uma alteração no menu passa a valer para as três telas.
3. **Como os dados sobrevivem ao redirecionamento?** O servidor guarda o cadastro na sessão. O cookie identifica essa sessão na próxima requisição.
4. **Como exibir a confirmação uma vez?** A página de resultado copia a mensagem para uma variável e remove somente a chave de confirmação da sessão.
5. **Qual a diferença entre remover uma chave e encerrar a sessão?** unset remove um valor escolhido. O logout limpa os valores, expira o cookie e destrói a sessão no servidor.
6. **Por que validar e escapar?** O servidor recebe qualquer texto enviado por um cliente. As regras verificam os valores recebidos e o escape permite exibir o texto do estudante com segurança no HTML.
