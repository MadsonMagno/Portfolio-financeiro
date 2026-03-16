<template>

    <div class="row">

        <div class="col-md-11">

            <table id="example2" class="table table-striped table-bordered table-sm table-hover display responsive nowrap" style="width:50%">
                <thead>
                <tr>
                    <th>STATUS</th>
                    <th>Opções</th>
                    <th>VALOR</th>
                    <th>DATA ATENDIMENTO</th>
                    <th>PACIENTE</th>
                    <th>PRESTADOR</th>
                    <th>ATIVIDADE</th>
                    <th>PROCEDIMENTO</th>
                    <th>VLR REPASSE</th>
                    <th>QUANTIDADE</th>
                    <th>COD CONVENIO</th>
                    <th>CONVENIO</th>
                    <th>COD PRESTADOR</th>
                    <th>COD PROCEDIMENTO</th>
                    <th>DATA REPASSE</th>
                    <th>REPASSE</th>
                    <th>ATENDIMENTO</th>

                </tr>
                </thead>
                <tbody>



                </tbody>
            </table>

        </div>



    </div>

</template>

<script>


export default {
    props: ['dados'],
    methods:{

        label(label){
            return 'label-'+ label;
        },


    }


}
</script>
<style>

</style>
