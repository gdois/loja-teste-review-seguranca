# Loja

Loja virtual em Laravel. Valores em dinheiro são sempre inteiros em centavos.
Regra de negócio fica em `app/Services`; controllers só validam e delegam.
Todo acesso a dados de um cliente precisa verificar o dono do registro.
