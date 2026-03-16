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

            <div v-show="page" class="alert alert-danger alert-dismissable">
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                Alterações em massa atribui o valor do honorário ao valor do repasse, caso esses valores não sejam iguais, faça a alteração manualmente pela tela do financeiro.
            </div>


        <div>

            <div class="row">
                <div class="col-md-6">

                    <input type="hidden" id="chave"  class="form-control">
                    <input type="hidden" id="valores"  class="form-control">

                    <div class="form-group"  ><label>Status</label>

                            <select class="form-control" name="status" required v-model="status">
                            <option value="">Selecione uma opção...</option>
                                <option value="Aguardando">Aguardando</option>
                                <option value="Pendente" >Pendente</option>
                                <option value="Comprometido">Comprometido</option>
                                <option value="Quitado" >Quitado</option>
                        </select>



                    </div>
                    <div class="form-group" ><label>Número Nota Fiscal</label> <input type="text" name="nota_fiscal" v-model="nota"  class="form-control"></div>

                </div>
                <div class="col-md-6">

                <div class="form-group"><label>Data Pagamento</label> <input type="date"  v-model="data" name="data_pagamento" class="form-control" value=""></div>
                    <div class="form-group" ><label>Valor Pago</label> <input type="number" v-model="valor" step="0.01" v-bind:disabled="page" id="valor_pago"  name="valor_pago" class="form-control"></div>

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
