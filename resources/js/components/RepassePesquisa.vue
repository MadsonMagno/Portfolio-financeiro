<template>

    <div>
    <div class="row">

            <div class="col-md-3">
                <div class="form-group"><label>Número Repasse</label>
                <input type="text" v-model='repasse' @keydown.enter="localizar" name="nota_fiscal" class="form-control" id="repasse">
                </div>

            </div>


            <div class="col-md-3">
                <div class="form-group"><label>Pesquisar</label><br>
                <button type="text" @click="localizar" class="btn btn-primary" name="Pesquisar">Pesquisar</button>
                </div>

            </div>



        </div>




            <repasse-table
            :dados="atendimentos"


            ></repasse-table>






    </div>





</template>

<script>

import axios from 'axios'
import RepasseTable from './RepasseTable'
import {eventHub} from '../app';


import $ from 'jquery';
import dt from 'datatables.net';
import rs from 'datatables.net-responsive-bs4';


export default {
    data(){
        return {

            repasse: 15275,
            atendimentos : null
        }
    },
    created: function(){
        eventHub.$on('historico', this.localizar)
    },
    components:{
        RepasseTable
    },
    methods:{
        setTable(){

            $('#example2').DataTable( {
                data: this.atendimentos,
                columns:[
                    {data: 'status'},
                    {data: 'opcoes'},
                    {data: 'REPASSE'},
                    {data: 'dt_atendimento'},
                    {data: 'PACIENTE'},
                    {data: 'PRESTADOR'},
                    {data: 'DS_ATI_MED'},
                    {data: 'PROCEDIMENTO'},
                    {data: 'pago'},
                    {data: 'QT_LANCAMENTO'},
                    {data: 'CD_CONVENIO'},
                    {data: 'CONVENIO'},
                    {data: 'CD_PRESTADOR'},
                    {data: 'CD_PRO_FAT'},
                    {data: 'DATA_REPASSE'},
                    {data: 'CD_REPASSE'},
                    {data: 'CD_ATENDIMENTO'},
                ],
                destroy: true,
                responsive: true,
                searching : false,
                paging: false,
                ordering:false,
                info:false

            });



        },
        localizar() {

            axios.get('/admin/getRepasse',{
                params:{
                    repasse: this.repasse,
                    atendimento: this.atendimento
                }
            })
            .then(response => {
                this.atendimentos = this.formated(response.data)
                this.setTable()
            })

        },
        formated(atendimentos){
            atendimentos.forEach(element => {
                var stts = element.status;
                element.status = '<span class="label label-' + element.label + '">' + element.status +  '</span>'
                if (stts == 'Quitado') {
                    element.opcoes = '<button disable class="btn btn-default btn-xs">Quitado</button>'
                }else{
                    element.opcoes = '<button class="btn btn-default btn-xs" onClick="setarChave(\''+ element.chave + '\',\'' + element.REPASSE  +'\')" data-toggle="modal" data-target="#exampleModal">Selecionar</button>'
                }



            });

            return atendimentos;

        }




    },
    mounted(){
        this.localizar()
    }

}
</script>
