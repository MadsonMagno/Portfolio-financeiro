<?php

use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ExtratoController;
use App\Http\Controllers\Backend\HistoricoController;
use App\Http\Controllers\Backend\RepasseController;
use App\Http\Controllers\Backend\PagamentoController;
use App\Http\Controllers\Backend\AgendaController;
use App\Http\Controllers\Backend\AgendamentoController;
use App\Http\Controllers\Backend\FaturamentoController;

// All route names are prefixed with 'admin.'.
Route::redirect('/', '/admin/dashboard', 301);
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('sugestao', [DashboardController::class, 'sugestao'])->name('sugestao');

Route::get('extrato', [ExtratoController::class, 'index'])->name('extrato');
Route::post('extrato', [ExtratoController::class, 'store'])->name('extrato');
Route::get('extrato/{id}/edit', [ExtratoController::class, 'edit'])->name('extrato.edit');
Route::get('extrato/{id}', [ExtratoController::class, 'show'])->name('extrato.show');
Route::get('receber', [ExtratoController::class, 'receber'])->name('extrato.receber');
Route::get('recebido', [ExtratoController::class, 'recebido'])->name('extrato.recebido');
Route::get('faturamento/relatorio', [FaturamentoController::class, 'relatorio'])->name('faturamento.relatorio');
Route::any('insert', [FaturamentoController::class, 'insert'])->name('insert');

Route::resource('historico', 'HistoricoController');
Route::resource('pagamento', 'PagamentoController');
Route::resource('repasse', 'RepasseController');
Route::resource('faturamento', 'FaturamentoController');

Route::get('atualiza', [RepasseController::class, 'atualiza'])->name('atualiza');
Route::get('getProgress', [RepasseController::class, 'getProgress'])->name('getProgress');
Route::get('relatorio', [PagamentoController::class, 'relatorio'])->name('relatorio');

Route::get('getRepasse',[RepasseController::class, 'getRepasse'])->name('getRepasse');
Route::post('setHistorico',[HistoricoController::class, 'setHistorico'])->name('setHistorico');

Route::post('sendemail', [PagamentoController::class, 'sendemail'])->name('sendemail');
Route::get('getEmails', [PagamentoController::class, 'getEmails'])->name('getEmails');


Route::get('agenda', [AgendaController::class, 'agenda'])->name('agenda');
Route::get('agendamento', [AgendamentoController::class, 'agendamento'])->name('agendamento');
Route::get('getHistorico', [AgendamentoController::class, 'getHistorico'])->name('getHistorico');



