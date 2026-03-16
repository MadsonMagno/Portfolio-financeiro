<template>

<div class="modal" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">



        <div>

            <div class="row">
                <div class="col-md-6">

                    <input type="hidden" id="chave"  class="form-control">
                    <input type="hidden" id="valores"  class="form-control">

                    <div class="form-group"  ><label>Status</label>

                            <select class="form-control" name="status" required v-model="status">
                            <option value="">Selecione uma opção...</option>
                                     <option value="REPASSE GERADO">REPASSE GERADO</option>
                                     <option value="PROCESSO COM PENDÊNCIA  MÉDICA">PROCESSO COM PENDÊNCIA  MÉDICA</option>
                                     <option value="PROCESS AGUARDANDO AUTORIZAÇÃO DO CONVÊNIO" >PROCESS AGUARDANDO AUTORIZAÇÃO DO CONVÊNIO</option>
                                     <option value="PROCESSO CIR ELETIVA COM (CÓDIGO EXCEDENTE) AGUARDANDO AUTORIZAÇÃO"> PROCESSO CIR ELETIVA COM (CÓDIGO EXCEDENTE) AGUARDANDO AUTORIZAÇÃO</option>
                                     <option value="PROCESSO CIR DE URGÊNCIA(FOI NEGADA, NÃO POSSUI  PERTINÊNCIA TÊCNICA)" >PROCESSO CIR DE URGÊNCIA(FOI NEGADA, NÃO POSSUI  PERTINÊNCIA TÊCNICA)</option>
                                     <option value="PROCESSO PROCEDIMENTO NÃO COMTEMPLA 2º AUXILIAR" >PROCESSO PROCEDIMENTO NÃO COMTEMPLA 2º AUXILIAR</option>
                                     <option value="PROCESSO PENDENTE  COM DIVERGÊNCIA ENTRE B.A  DESCRIÇÃO CIRÚRGICA" >PROCESSO PENDENTE  COM DIVERGÊNCIA ENTRE B.A  DESCRIÇÃO CIRÚRGICA</option>
                                     <option value="PROCEDIMENTO SUBSTITUIDO PELO  MEDICO AUDITOR" >PROCEDIMENTO SUBSTITUIDO PELO  MEDICO AUDITOR</option>
                                     <option value="PROCESSO COM FATURAMENTO DIRETO ENTRE O PROFISSIONAL E O CONVÊNIO">PROCESSO COM FATURAMENTO DIRETO ENTRE O PROFISSIONAL E O CONVÊNIO</option>
                                     <option value="PROCESSO  COM FATURAMENTO APENAS DA TAXA DE VIDEO">PROCESSO  COM FATURAMENTO APENAS DA TAXA DE VIDEO</option>
                                     <option value="PROCESSO DA EQUIPE DR DAHER">PROCESSO DA EQUIPE DR DAHER</option>
                                        <option value="PROCESSO PARTICULAR OU MEDSTAR">PROCESSO PARTICULAR OU MEDSTAR</option>

                        </select>



                    </div>

                </div>




            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group"><label>Comentários:</label> <textarea v-model="comentario"  name="comentario"  class="form-control"></textarea></div>
                </div>

            </div>


        </div>
      </div>
      <div class="modal-footer">
        <button type="button" @click="getChave" class="btn btn-primary">Salvar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>




</template>

<script>

import axios from 'axios';
import {eventHub} from '../app';


export default {
    data(){
        return{

            status:'',
            nota:null,
            data:null,
            valor:null,
            comentario:null,
            page:null

        }
    },
    props: ['myurl'],
    mounted: function(){
        if(this.myurl == "http://medico.hospitaldaher.com.br/admin/pagamento"){
            this.page = true;
        }
    },
    methods: {
        getChave(){


            if (this.status == '') {
                alert('O campo status é obrigatório')
            }else{

                var chave = document.getElementById('chave').value;
                var valores = document.getElementById('valores').value;

                axios.post('/admin/setHistorico',{
                    params:{
                        chave: chave,
                        status:this.status,
                        nota_fiscal:this.nota,
                        data_pagamento:this.data,
                        valor_pago:this.valor,
                        comentario:this.comentario,
                        valores:valores
                    }
                })
                .then(response => {
                    this.limpar();
                    $('#exampleModal').modal('hide');

                    eventHub.$emit('historico');


                     if(response.data.multi == 1){
                         location.reload();
                     }

                })


            }






        },
        limpar(){
            this.status ='',
            this.nota ='',
            this.data ='',
            this.valor ='',
            this.comentario =''
        }
    }
}
</script>

<style>

</style>
