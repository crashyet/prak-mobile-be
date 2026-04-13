<?php

namespace App\Controllers;

use App\Models\Member;
use App\Models\MemberToken;

class RegistrasiController extends RestfulController {
    public function registrasi(){
        $data = [
          'nama' => $this->request->getVar('nama'),
          'email' => $this->request->getVar('email'),
          'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT)  
        ];

        $model = new Member();
        $model->save($data);
        return $this->responHasil(200, 'true', 'Registrasi Berhasil');
    }

    public function login(){
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $model = new Member();
        $data = $model->where('email', $email)->first();

        if($data){
            $hash = $data['password'];
            if(password_verify($password, $hash)){
                $token = md5(uniqid(rand(), true));
                $modelToken = new MemberToken();
                $modelToken->save([
                    'member_id' => $data['id'],
                    'auth_key' => $token
                ]);

                return $this->responHasil(200, 'true', 'Login Berhasil');
            }else{
                return $this->responHasil(401, 'false', 'Password Salah');
            }
        }else{
            return $this->responHasil(404, 'false', 'Email Tidak Ditemukan');
        }
    }
}