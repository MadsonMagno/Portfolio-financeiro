@component('mail::message')

# Prezado Dr (a),

Solicito emissão de nota fiscal referente aos pacientes relacionados no arquivo em anexo.

Observações:


1.  Os dados para emissão da nota fiscal

    Hospital Lago Sul S/A
    Cnpj: 00.382.069/0001-27
    Insc. Est: 07.335.395/001-28
    SHIS QI 07 Bloco F Lago Sul – CP: 71.600-700


2. Todas as notas deverão conter obrigatoriamente os dados bancários da Clínica no campo de observação da nota fiscal.


3. Lembrando que agora só realizamos o pagamento de honorários dos médicos que constam como sócios no contrato social da clínica, caso contrário o(s) mesmo(s) que não se enquadram nessa recomendação, deverão se cadastrar na condição participativa de Sócio de alguma clínica, ou abrir uma empresa para receber os respectivos honorário.

4. Caso tenha dúvidas favor entre em contato com Taynara no 3213-4868, financeiro03@hospitaldaher.com.br e contasapagar@hospitaldaher.com.br .

{{$detalhes['mensagem']}}



Atenciosamente,<br>
{{ config('app.name') }}
@endcomponent
