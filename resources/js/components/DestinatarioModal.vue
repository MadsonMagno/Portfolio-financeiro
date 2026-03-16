<template>

<div class="modal" id="DestinatarioModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div>

            <!-- <div class="row">
                <div class="col-md-12">


                    <div class="form-group" >
                        <label>Email</label>
                        <input type="text" name="nota_fiscal" v-model="nota"  class="form-control">
                    </div>

                </div>

            </div> -->

            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered" id="destinatario_table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Selecionar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="email in emails" v-if="email.DS_EMAIL != null" :key="email.id">
                                <td>{{ email.NM_PRESTADOR }}</td>
                                <td>{{ email.DS_EMAIL }}</td>
                                <td><button @click="add_tag(email.DS_EMAIL)" class="btn btn-xs btn-primary">Selecionar</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>


        </div>
      </div>
      <div class="modal-footer">
        <!-- <button type="button"  class="btn btn-primary">Salvar</button> -->
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>




</template>

<script>

import axios from 'axios';
import {eventHub} from '../app';
import $ from 'jquery';
import dt from 'datatables.net';



export default {
    data(){
        return{

            emails:''

        }
    },
    mounted: function(){
        this.getEmails();
    },
    methods: {
        getEmails(){

                axios.get('/admin/getEmails')
                .then(response => {

                    this.emails = response.data;
                    // $('#destinatario_table').DataTable({
                    //     destroy: true
                    // });
                    // $('#exampleModal').modal('hide');

                }).then(function() {
                     $('#destinatario_table').DataTable({
                        destroy: true
                     });
                });

        },
        add_tag(email){
            add_tag(email);
        }


    }
}
</script>

<style>

</style>
