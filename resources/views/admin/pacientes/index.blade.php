@inject('histo', 'App\Models\Historial')
@extends('layouts.app')
@section('title', 'Pacientes')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-header">


                    <div class="row">
                        <!-- The Modal -->
                        <div class="modal fade" id="myModal">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" id="content_modal">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">
                                            <i class="fa fa-user-plus"></i> Registro de Pacientes
                                        </h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>

                                    </div>

                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        {!! Form::open(['route' => ('pacientes.store'), 'method' => 'POST', 'files' => true]) !!}
                                        <input type="hidden" name="id_tbl" id="id_tbl">
                                        <input type="hidden" name="id_h" id="id_h">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <!--
                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                                                                <small style="font-size: 11pt;">Tipo documento</small>
                                                                {!! Form::select('TipoDoc', ['DNI' => 'DNI', 'RUC' => 'RUC'], null, ['class' => 'form-control', 'placeholder' => '- - Seleccione - -', 'required', 'id' => 'tipo']) !!}
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                                                                <small style="font-size: 11pt;">N° documento</small>
                                                                <input type="text" name="NumDoc" id="docu"
                                                                    maxlength="11" minlength="8" class="form-control"
                                                                    value="" required="" placeholder="N° de documento"
                                                                    onKeyPress="return soloNumeros(event)">
                                                            </div>

                                                        </div>
                                                        <input type="hidden" id="val_docu">
                                                        <input type="hidden" id="val_correo">
                                                        -->
                                                        <div class="row">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Nombre</small>
                                                                <input type="text" name="nombre" class="form-control"
                                                                    style="text-transform: capitalize" value=""
                                                                    required="" placeholder="Nombre y apellido"
                                                                    id="nombre">
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                                <small style="font-size: 11pt;">Edad</small>
                                                                <input type="text" name="edad" class="form-control"
                                                                    style="text-transform: capitalize" value=""
                                                                    required="" placeholder="Edad" id="edad">
                                                            </div>
                                                        </div>
                                                    
                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                                                <small style="font-size: 11pt;">Sexo</small>
                                                                <select name="sexo" class="form-control" required
                                                                    id="v1">
                                                                    <option value="">Seleccione..</option>
                                                                    <option value="1">Femenino</option>
                                                                    <option value="0">Masculino</option>
                                                                </select>

                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Domicilio</small>
                                                                <input type="text" name="domicilio" class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required="" placeholder="Domicilio" id="domicilio">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Colonia</small>
                                                                <input type="text" name="colonia" class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required="" placeholder="Colonia" id="colonia">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Localidad</small>
                                                                <input type="text" name="colonia" class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required="" placeholder="Localidad" id="localidad">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Email</small>
                                                                <input type="email" name="email" class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required="" placeholder="Correo electrónico"
                                                                    id="email">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Telefono</small>
                                                                <input type="text" name="Telefono" maxlength="9"
                                                                    class="form-control" value="" required=""
                                                                    placeholder="Telefono de casa" minlength="6"
                                                                    onKeyPress="return soloNumeros(event)"
                                                                    id="telefono">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Celular</small>
                                                                <input type="text" name="celular" maxlength="9"
                                                                    class="form-control" value="" required=""
                                                                    placeholder="Celular" minlength="6"
                                                                    onKeyPress="return soloNumeros(event)" id="celular">
                                                                <br>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <div
                                                                style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                                <br><b>Responsable del paciente</b>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                <br><small style="font-size: 11pt;">En caso de ser menor
                                                                    de edad, adulto mayor o presentar capacidades
                                                                    diferentes:</small>
                                                            </div>
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <br><small style="font-size: 11pt;">Nombre del
                                                                    responsable</small>
                                                                <input type="text" name="name_responsable"
                                                                    class="form-control"
                                                                    style="text-transform: capitalize" value=""
                                                                    required="" placeholder="Nombre del responsable"
                                                                    id="name_responsable">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Parentesco o relación
                                                                    con el paciente </small>
                                                                <input type="text" name="parentesco"
                                                                    class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required=""
                                                                    placeholder="Parentesco o relación con el paciente"
                                                                    id="parentesco">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Domicilio</small>
                                                                <input type="text" name="domicilio_responsable"
                                                                    class="form-control"
                                                                    style="text-transform:lowercase;" value=""
                                                                    onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                    required="" placeholder="Domicilio del responsable"
                                                                    id="domicilio_responsable">
                                                            </div>
                                                        </div>

                                                        <div class="row" style="margin-top: 5px;">
                                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                                                <small style="font-size: 11pt;">Telefono</small>
                                                                <input type="text" name="telefono_responsable"
                                                                    maxlength="9" class="form-control" value=""
                                                                    required="" placeholder="Telefono del responsable"
                                                                    minlength="6" onKeyPress="return soloNumeros(event)"
                                                                    id="telefono_responsable">
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-8">
                                                                <br><label for=""><b>Padecimiento actual</b></label>
                                                                <textarea class="form-control" required
                                                                    placeholder="Motivo de la consulta"
                                                                    name="motivo_consul" id="v7"></textarea>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div
                                                    style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                    <b>Antecedentes heredofamiliares:</b>
                                                </div>
                                            </div>
                                           
                                            <!--<div class="col-lg-12" id="div_ant_her" style="overflow: scroll;overflow-x: hidden;">-->
                                            <!--<div style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                <b>Historia Clínica</b>
                                            </div>-->
                                           <div class="col-lg-12">
                                               
                                                <table class="table">
                                                    <tr>
                                                        <td><b>Neoplastia(cáncer)</b></td>
                                                        <td>
                                                            <select name="trata_medic" class="form-control" required
                                                                id="v1">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_neoplastia"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_neoplastia">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Padecimientos mentales neurológicos</b></td>
                                                        <td>
                                                            <select name="propen_hemo" class="form-control" required
                                                                id="v2">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_pmn" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_pmn">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Obesidad</b></td>
                                                        <td>
                                                            <select name="alergico" class="form-control" required
                                                                id="v3">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_obesidad" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_obesidad">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Hipertensión arterial</b></td>
                                                        <td>
                                                            <select name="hipertenso" class="form-control" required
                                                                id="v4">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_hipertenso"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_hipertenso">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Diabetes</b></td>
                                                        <td>
                                                            <select name="diabetico" class="form-control" required
                                                                id="v5">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_diabetes" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_diabetes">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Padecimientos hematológicos </b></td>
                                                        <td>
                                                            <select name="embarazada" class="form-control" required
                                                                id="v6">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_ph" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_ph">
                                                        </td>
                                                    <tr>
                                                        <td><b>Malformaciones congénitas </b></td>
                                                        <td>
                                                            <select name="embarazada" class="form-control" required
                                                                id="v6">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_mc" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_mc">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Problemas cardiacos </b></td>
                                                        <td>
                                                            <select name="embarazada" class="form-control" required
                                                                id="v6">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_pc" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_pc">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Asma</b></td>
                                                        <td>
                                                            <select name="embarazada" class="form-control" required
                                                                id="v6">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_asma" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_asma">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Hemofilia </b></td>
                                                        <td>
                                                            <select name="embarazada" class="form-control" required
                                                                id="v6">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_hemofilia"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="" id="resp_hemofilia">
                                                        </td>
                                                    </tr>

                                                </table>
                                            </div>
                                           
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <label for=""><b>Otro:</b></label>
                                                    <textarea class="form-control"
                                                        placeholder="Otro antecedente heredofamiliar"
                                                        name="otro_antecedente_heredofamiliar" id="v8"></textarea>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <label for=""><b>Diagnóstico:</b></label>
                                                    <textarea class="form-control" placeholder="Diagnóstico"
                                                        name="diagnostico" id="v8"></textarea>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <label for=""><b>Observaciones:</b></label>
                                                    <textarea class="form-control" placeholder="Observaciones"
                                                        name="observacion" id="v9"></textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <label for=""><b>Referido por:</b></label>
                                                    <input class="form-control" placeholder="Referido por"
                                                        name="referido" id="v10">
                                                </div>
                                            </div>
                                            <br>
                                          
                                            <!--</div>-->

                                            <div class="col-lg-12">
                                                <div
                                                    style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                    <b>Antecedentes personales patológicos:</b>
                                                </div>
                                            </div>
                                            <div class="col-lg-12" id="div_ant_pat"
                                                style="overflow: scroll;overflow-x: hidden;">
                                                <table class="table">
                                                    <tr>
                                                        <td><b>¿Has sido hospitalizado? </b></td>
                                                        <td>
                                                            <select name="hospitalizado" class="form-control" required
                                                                id="v1">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_hospotalizado"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required=""
                                                                placeholder="Fecha, tiempo, motivo, complicaciones"
                                                                id="resp_hospitalizado">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>¿Ha sido operado alguna vez? </b></td>
                                                        <td>
                                                            <select name="operado" class="form-control" required
                                                                id="v2">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_operado" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required=""
                                                                placeholder="Fecha, tiempo, motivo, complicaciones"
                                                                id="resp_operado">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Alergias </b></td>
                                                        <td>
                                                            <select name="alergias" class="form-control" required
                                                                id="v1">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">Antibióticos</option>
                                                                <option value="0">Analgésicos</option>
                                                                <option value="0">Anestésicos</option>
                                                                <option value="0">Alimentos</option>
                                                                <option value="0">otros</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_alergia" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Especifique" id="resp_alergia">
                                                        </td>
                                                    </tr>

                                                </table>

                                                <table class="table">
                                                    <tr>
                                                        <td><b>Cartilla de vacunación </b></td>
                                                        <td>
                                                            <select name="cartilla_vacunación" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td><b>Esquema completo </b></td>
                                                        <td>
                                                            <select name="esquema_completo" class="form-control"
                                                                required id="ec">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="resp_cartilla" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Especificar cual falta"
                                                                id="resp_cartilla">
                                                        </td>
                                                    </tr>
                                                </table>

                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <label for=""><b>¿Ha tenido algún traumatismo? (Mencionar sitio
                                                                y fecha)</b></label>
                                                        <input class="form-control"
                                                            placeholder="Mencionar sitio y fecha" name="traumatismo"
                                                            id="v10">
                                                    </div>
                                                </div>

                                                <table class="table">
                                                    <tr>
                                                        <td><b>Adicciones</b></td>
                                                        <td>
                                                            <select name="cartilla_vacunación" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">Tabaco</option>
                                                                <option value="0">Alcohol</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input class="form-control" placeholder="otro"
                                                                name="otra_adiccion" id="v10">
                                                        </td>
                                                        <td>
                                                            <input class="form-control"
                                                                placeholder="Frecuencia de consumo"
                                                                name="frecuencia_consumo" id="v10">
                                                        </td>
                                                    </tr>
                                                </table>

                                                <table class="table">
                                                    <tr>
                                                        <td><b>¿Ha tomado algún medicamento recientemente?</b></td>
                                                        <td>
                                                            <select name="toma_medicamento" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input class="form-control" placeholder="¿Cuál?"
                                                                name="cual_medicamento" id="v10">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>¿Ha tenido algún problema con la anestesia dental o
                                                                anestesia general?</b></td>
                                                        <td>
                                                            <select name="problema_anestecia" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input class="form-control" placeholder="¿Cuál? "
                                                                name="cual    _anestecia" id="v10">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>¿Está embarazada? </b></td>
                                                        <td>
                                                            <select name="embarazo" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>

                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="col-lg-12">
                                                <div
                                                    style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                    <b>Padecimientos sistémicos y bucales previos: </b>
                                                </div>
                                            </div>
                                            <div class="col-lg-12" id="div_historial"
                                                style="overflow: scroll;overflow-x: hidden;">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <label for=""><b>(Diabetes, hipertensión arterial, enfermedades
                                                                del corazón(angina de pecho, infarto, tromboembolia,
                                                                marcapasos, bypass), radioterapia, quimioterapia,
                                                                padecimientos reumatológicos(artritis, osteoporosis),
                                                                hepatitis, anemia, enfermedad tiroidea, padecimientos
                                                                mentales(convulsiones, desmayos, migraña, neuralgia),
                                                                tuberculosis, o vive con personas con ese padecimiento,
                                                                enfermedades de la piel, transplante de órganos,
                                                                enfermedades digestivas, enfermedades de transmisión
                                                                sexual(SIDA, VPH, etc.) asma, problemas oculares,
                                                                convulsiones, epilepsia, padecimientos
                                                                hematológicos(hemorrágicos, hemofilia, anemia,
                                                                leucemia), malformaciones congénitas(síndromes),
                                                                desmayos, cáncer, obesidad, diagnosticada, problemas del
                                                                hígado, riñón u otros:</b></label>
                                                        <textarea class="form-control"
                                                            placeholder="Agregar padecimientos" name="padecimientos_sbp"
                                                            id="v8"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <br><br>

                                            <div class="col-lg-12">
                                                <div
                                                    style="display: flex;padding: 5px;border-radius: 10px;background-color: #E2F6F7;justify-content: center;">
                                                    <b>Factores de riesgo y antecedentes personales no patológicos </b>
                                                </div>
                                            </div>
                                            <div class="col-lg-12" id="div_historial"
                                                style="overflow: scroll;overflow-x: hidden;">
                                                <div class="col-lg-12">
                                                    <div
                                                        style="display: flex;padding: 5px;border-radius: 10px;background-color: #f0fcfc;justify-content: center;">
                                                        <b>Nivel Socioeconómico </b>
                                                    </div>
                                                </div>
                                                <table class="table">
                                                    <tr>
                                                        <td><b>¿Su vivienda tiene piso? </b></td>
                                                        <td>
                                                            <select name="tiene_piso" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Su vivienda esta hecha de: </b></td>
                                                        <td>
                                                            <select name="tiene_piso" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="0">Ladrillo</option>
                                                                <option value="1">Adobe</option>
                                                                <option value="2">Madera</option>
                                                                <option value="3">Lamina</option>
                                                                <option value="4">Otro</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Servicios intradomiciliarios: </b></td>
                                                        <td>
                                                            <input type="text" name="resp_servicios"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Mencionar Sesrvicios"
                                                                id="resp_servicios">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Zona geográfica: </b></td>
                                                        <td>
                                                            <input type="text" name="resp_zona" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Zona geográfica"
                                                                id="resp_zona">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Ocupación: </b></td>
                                                        <td>
                                                            <input type="text" name="ocupación" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Ocupación" id="ocupacion">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>¿Tiene accesos a los servicios de salud? </b></td>
                                                        <td>
                                                            <input type="text" name="resp_servicios_salud"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Servicios de salud"
                                                                id="resp_servicios_salud">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Actividad física </b></td>
                                                        <td>
                                                            <select name="actividad_fisica" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="frecuencia_ejercicio"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Frecuencia ejercicio"
                                                                id="frecuencia_ejercicio">
                                                        </td>
                                                    </tr>
                                                </table>

                                                <div class="col-lg-12">
                                                    <div
                                                        style="display: flex;padding: 5px;border-radius: 10px;background-color: #f0fcfc;justify-content: center;">
                                                        <b>Hábitos higiénicos </b>
                                                    </div>
                                                </div>
                                                <table class="table">
                                                    <tr>
                                                        <td><b>Número de veces que cepilla los dientes al día: </b></td>
                                                        <td>
                                                            <input type="text" name="frecuencia_cepillado"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Frecuencia cepillado"
                                                                id="frecuencia_cepillado">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Tipo de cepillo: </b></td>
                                                        <td>
                                                            <input type="text" name="tipo_cepillo" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Tipo de cepillo"
                                                                id="tipo_cepillo">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Usa hilo dental </b></td>
                                                        <td>
                                                            <select name="hilo_dental" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="frecuencia_hilodental"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required=""
                                                                placeholder="Frecuencia de uso de hilo dental"
                                                                id="frecuencia_hilodental">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Usa enjuague bucal </b></td>
                                                        <td>
                                                            <select name="hilo_dental" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="cual_enjuague" class="form-control"
                                                                style="text-transform:lowercase;" value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="¿Cuál lenguaje usa?"
                                                                id="cual_enjuague">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="frecuencia_enjuague"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required=""
                                                                placeholder="Frecuencia de uso de enjuague bucal"
                                                                id="frecuencia_enjuague">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Otro auxiliar de higiene bucal que use:</b></td>
                                                        <td>
                                                            <input type="text" name="aux_higiene_bucal"
                                                                class="form-control" style="text-transform:lowercase;"
                                                                value=""
                                                                onkeyup="javascript:this.value=this.value.toLowerCase();"
                                                                required="" placeholder="Otro auxial de higiene bucal"
                                                                id="aux_higiene_bucal">
                                                        </td>
                                                    </tr>
                                                </table>

                                                <div class="col-lg-12">
                                                    <div
                                                        style="display: flex;padding: 5px;border-radius: 10px;background-color: #f0fcfc;justify-content: center;">
                                                        <b>Hábitos alimenticios </b>
                                                    </div>
                                                </div>
                                                <table class="table">
                                                    <tr>
                                                        <td><b>Cuantas comidas al día </b></td>
                                                        <td>
                                                            <select name="comidas_al_dia" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="0">1</option>
                                                                <option value="1">2</option>
                                                                <option value="2">3</option>
                                                                <option value="3">Más de 3</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Como considera la calidad de su alimentación </b></td>
                                                        <td>
                                                            <select name="comidas_al_dia" class="form-control" required
                                                                id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="0">Buena</option>
                                                                <option value="1">Regular</option>
                                                                <option value="2">Pobre</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Consume golosinas u otro tipo de alimentos entre las
                                                                comidas </b></td>
                                                        <td>
                                                            <select name="consume_golosinas" class="form-control"
                                                                required id="cv">
                                                                <option value="">Seleccione..</option>
                                                                <option value="1">SI</option>
                                                                <option value="0">NO</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                </table>

                                            </div>
                                        
                                        </div>

                                        <hr>
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <button type="button" class="btn btn-dark" data-dismiss="modal"><i
                                                        class="fa fa-remove"></i> Cancelar</button>
                                                <button class="btn btn-success" style="margin-right: 5px;" disabled
                                                    id="btn_guardar"> <i class="fa fa-check"></i> Guardar</button>

                                            </div>
                                        </div>


                                        {!! Form::close() !!}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                            <a href="{{ route('home') }}" class="btn btn-link"><i class="fa fa-reply"></i> Volver </a>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                            <a href="{{ route('home') }}" class="btn btn-primary" data-toggle="modal"
                                data-target="#myModal" onclick="nuevo();"><i class="fa fa-user-plus"></i> Nuevo
                                paciente</a>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            {!! Form::open(['route' => 'pacientes.index', 'method' => 'GET']) !!}
                            <div class="input-group">
                                {!! Form::text('name', null, [
    'class' => 'form-control',
    'placeholder' => 'Buscar paciente...',
    'aria-describedby' => 'search',
    'id' => 'buscar'
])!!}
                                <button class="btn btn-success" style="margin-left: -3px;"> <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                            <a href="{{ route('pacientes.index') }}" class="btn btn-info"><i
                                    class="fa fa-refresh"></i></a>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-lg-12" style="overflow-x: scroll;">



                            <table class="table table-striped"
                                style="border-width: 1px;border-style: dashed;border-color: #01578E;">
                                <thead style="background-color: #E0E8FD;color: #01578E;">
                                    <th>Nombre</th>
                                    <th>Edad</th>
                                    <!--<th>Usuario</th>
                                    <th>Email</th>
                                    <th>Telefono</th>-->
                                    <th>Opciones</th>
                                </thead>
                                <tbody>
                                    @foreach($viewUsers as $usu)
                                                <!--<php
                                        //$foto = $usu->Foto;
                                                ?-->
                                                                        <tr>
                                                                            <td>
                                                                                <a href="{{ route('paciente.historial', $usu->id) }}"
                                                                                    class="btn btn-link btn-sm" target="_blank">
                                                                                    <i class="fa fa-print"></i> {{ $usu->name }}
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                {{ $usu->edad }}
                                                                            </td>
                                                                            

                                                                                <?php    $dt_h = $histo::where('idPaciente', $usu->id)->first(); ?>

                                                                                <button type="button" class="btn btn-info btn-sm"
                                                                                    onclick="editar({{ $usu->id }},'{{ $usu->name }}','{{ $usu->edad }}')"
                                                                                    data-toggle="modal" data-target="#myModal">
                                                                                    <i class="fa fa-edit"></i> Editar
                                                                                </button>

                                                                                <form style="display: inline;" method="POST"
                                                                                    action="{{route('pacientes.destroy', $usu->id)}}">
                                                                                    {!! csrf_field() !!}
                                                                                    {!! method_field('DELETE') !!}
                                                                                    <button type="submit"
                                                                                        onclick="return confirm('¿Seguro que desea ELIMINAR. ?')"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <i class="fa fa-remove"></i> Eliminar
                                                                                    </button>
                                                                                </form>

                                                                            </td>
                                                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {!!$viewUsers->render()!!}


                    </div>





                    <br>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">


        function nuevo() {
            $('#id_tbl').val('');
            $('#tipo').val('');
            $('#docu').val('');
            $('#nombre').val('');
            $('#email').val('');
            $('#telefono').val('');
            $('#v1').val('');
            $('#v2').val('');
            $('#v3').val('');
            $('#v4').val('');
            $('#v5').val('');
            $('#v6').val('');
            $('#v7').val('');
            $('#v8').val('');
            $('#v9').val('');
            $('#v10').val('');
            $('#id_h').val('');
            $('#val_docu').val('');
            $('#val_correo').val('');
        }

        function editar(id, tipo_d, num, nombre, email, telf, v1, v2, v3, v4, v5, v6, v7, v8, v9, v10, id_h) {
            $('#id_tbl').val(id);
            $('#tipo').val(tipo_d);
            $('#docu').val(num);
            $('#nombre').val(nombre);
            $('#email').val(email);
            $('#telefono').val(telf);
            $('#v1').val(v1);
            $('#v2').val(v2);
            $('#v3').val(v3);
            $('#v4').val(v4);
            $('#v5').val(v5);
            $('#v6').val(v6);
            $('#v7').val(v7);
            $('#v8').val(v8);
            $('#v9').val(v9);
            $('#v10').val(v10);
            $('#id_h').val(id_h);
            $('#btn_guardar').prop('disabled', false);
            $('#docu').css('border-color', '#E7E4E4');
            $('#email').css('border-color', '#E7E4E4');
            $('#val_docu').val(num);
            $('#val_correo').val(email);

        }

        $(document).ready(function () {



            $('#div_ant_her').css('height', $(window).height() / 1.6);

            $('#tipo').change(function () {

                if ($('#tipo').val() == 'DNI') {
                    $('#docu').attr('maxlength', '8');
                    $('#docu').attr('minlength', '8');
                }
                else if ($('#tipo').val() == 'RUC') {
                    $('#docu').attr('maxlength', '11');
                    $('#docu').attr('minlength', '11');
                } else {
                    $('#docu').attr('maxlength', '11');
                    $('#docu').attr('minlength', '8');
                }
            });

            $('#div_ant_pat').css('height', $(window).height() / 1.6);

            $('#tipo').change(function () {

                if ($('#tipo').val() == 'DNI') {
                    $('#docu').attr('maxlength', '8');
                    $('#docu').attr('minlength', '8');
                }
                else if ($('#tipo').val() == 'RUC') {
                    $('#docu').attr('maxlength', '11');
                    $('#docu').attr('minlength', '11');
                } else {
                    $('#docu').attr('maxlength', '11');
                    $('#docu').attr('minlength', '8');
                }
            });



            $('#docu').change(function () { validar(); });
            $('#docu').keyup(function () { validar(); });

            $('#email').change(function () { validar(); });
            $('#email').keyup(function () { validar(); });
            //

            function validar() {
                var correo = $('#email').val();
                var numero = $('#docu').val();
                var idp = $('#id_tbl').val();
                var validar = 'no';

                if (idp == '') {
                    validar = 'si'
                } else {
                    if (correo != $('#val_correo').val() || numero != $('#val_docu').val()) {
                        validar = 'si'
                    }
                }

                if (correo != '' && numero != '' && validar == 'si') {
                    $.ajax({
                        url: "{{ route('validar.documento') }}",
                        data: { correo: correo, numero: numero },
                        method: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            console.log(data)
                            if (data.docu == 'Si' && numero != $('#val_docu').val()) {
                                $('#docu').css('border-color', '#F12E2E');
                                $('#btn_guardar').prop('disabled', true);
                            } else {
                                $('#docu').css('border-color', '#26C70C');
                                $('#btn_guardar').prop('disabled', false);
                            }

                            if (data.correo == 'Si' && correo != $('#val_correo').val()) {
                                $('#email').css('border-color', '#F12E2E');
                                $('#btn_guardar').prop('disabled', true);
                            } else {
                                $('#email').css('border-color', '#26C70C');
                                $('#btn_guardar').prop('disabled', false);
                            }
                        }
                    });
                }
            }

        });
    </script>


</div>



@endsection