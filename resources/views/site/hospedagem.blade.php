@extends('layouts.app')

@section('navbar')
    <div id="hospedagem" class="container text-center">
        <h2> Hospede seu site com o máximo de qualidade e segurança.</h2>
        <h3>Seu site na melhor empresa em web hosting do Brasil!</h3>
        <h4>Conheça os planos e escolha a melhor opção para ter a sua página na web:</h4><BR>
    </div>
    <hr>

    <div class="flex-container text-center">
        <div>Mais procurado</div>
    </div>
    <div class="container">
        <table class="table">
            <thead class="thead-light">
                <tr>
                    <th> Hospedagem I </th>
                    <th class="td_media"> Hospedagem II </th>
                    <th> Hospedagem III </th>
                </tr>
            </thead>
            <tbody>
                <td>
                    <p>
                        <li><strong>Efetuamos o Registramos do seu dominio. </strong> Será enviado boleto em seu nome, no
                            valor da tabela vigente na data do registro no RegistroBR. </li>
                    </p>
                    <p>
                        <li><strong>10 e-mails</strong> (500 MB cada)</li>
                    </p>
                    <p>
                        <li>1 usuário FTP</li>
                    </p>
                    <p>
                        <li>1</strong> Site</li>
                    </p>
                    <p>
                        <li>Armazenamento <strong>até 20gb</strong></li>
                    </p>
                    <p>
                        <li>Transferência <strong>ilimitada</strong></li>
                    </p>
                    <p>
                        <li>Até <strong>10</strong> Banco de Dados</li>
                    </p>
                </td>

                <td class="td_media">
                    <p>
                        <li><strong>Efetuamos o Registramos do seu dominio. Será enviado boleto em seu nome, no valor da
                                tabela vigente na data do registro no RegistroBR.</strong></li>
                    </p>
                    <p>
                        <li><strong>20 e-mails</strong> (1 GB cada)</li>
                    </p>
                    <p>
                        <li>1 usuário FTP</li>
                    </p>
                    <p>
                        <li>Até <strong>2</strong> Sites</li>
                    </p>
                    <p>
                        <li>Armazenamento <strong>50 GB</strong></li>
                    </p>
                    <p>
                        <li>Transferência <strong>ilimitada</strong></li>
                    </p>
                    <p>
                        <li>Até <strong>20 </strong> Banco de Dados</li>
                    </p>
                </td>

                <td>
                    <p>
                        <li><strong>Primeiro dominio grátis por 1 ano. O valor do domínio será cobrado na
                                renovação.</strong></li>
                    </p>
                    <p>
                        <li><strong>1 ano de SSL grátis.</strong> SSL grátis para domínio único no primeiro ano. O valor do
                            SSL será cobrado na renovação.</li>
                    </p>
                    <p>
                        <li><strong>30 e-mails</strong> (1 GB cada)</li>
                    </p>
                    <p>
                        <li>1 usuário FTP
                    </p>
                    </li>
                    </p>
                    <p>
                        <li>Até 05 <strong>Sites</strong></li>
                    </p>
                    <p>
                        <li>Armazenamento <strong>50GB</strong></li>
                    </p>
                    <p>
                        <li>até 50 <strong>Bancos de dados</strong></li>
                    </p>
                </td>
                <tr>
                    <td>
                        <div class="big">
                            <select>
                                <option>Selecione</option>
                                <option>Mensal</option>
                                <option>Anual</option>
                            </select>
                            R$ 20,00/Mês
                        </div>
                    </td>
                    <td class="td_media">
                        <select>
                            <option>Selecione</option>
                            <option>Mensal</option>
                            <option>Anual</option>
                        </select>
                        <div class="big">R$ 38,00/Mês</div>
                    </td>
                    <td>
                        <select>
                            <option>Selecione</option>
                            <option>Mensal</option>
                            <option>Anual</option>
                        </select>
                        <div class="big">R$ 45,00/Mês</div>
                    </td>
                </tr>
            </tbody>

        </table>

        <div type="button" class="btn btn-primary btn-lg btn-block btn-orcamento">
            <a href="https://api.whatsapp.com/send?phone=5511947464079&text=Olá! Pode gostaria de orçamento para desenvolvimento do meu site!"
                target="_blank" class="fancybox-2 btn btn-default">
                <span class="plus"><i class="fa fa-whatsapp"></i></span> Peça seu orçamento por Whatsapp clicando
                aqui!</a>
        </div>
        <div class="">
            <h3 class="contrato"> CONTRATO DE PRESTAÇÃO DE SERVIÇO
                DE HOSPEDAGEM DE SITE EM PDF </h3>
            <a href="contrato_hospedagem/CONTRATO-DE-HOSPEDAGEM-SITE.pdf">
                <h4 class="contratoh3">Baixe sua cópia</h4>
            </a>
        </div>
    </div>
@endsection
