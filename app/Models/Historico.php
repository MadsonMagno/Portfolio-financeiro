<?php

namespace App\Models;

use App\Models\Auth\User;
use Auth;
use Illuminate\Database\Eloquent\Model;


class Historico extends Model
{
    //
    protected $guarded = ['id'];

    public function usuario(){

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public static function boot(){

        parent::boot();

        self::creating(function($model){

            $model->user_id = Auth::user()->id;

        });



    }




    public function getLabelAttribute()
    {


        $label = $this->getLabel($this->attributes['status']);
        return $label;



    }

    public function getLabel($status){


        switch ($status) {
            case 'Aguardando':
                return 'sucess';
                break;
            case 'Pendente':
                return 'danger';
                break;
            case 'Comprometido':
                return 'warning';
                break;
            case 'Quitado':
                return 'info';
                break;

            default:
                return 'default';
                break;
        }



    }


    public function repasse(){


        return $this->belongsTo(Repasse::class, 'chave', 'chave');

    }

}
