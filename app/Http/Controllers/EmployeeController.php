<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function read()
    {
        
        $dados = json_decode(file_get_contents(storage_path('app/employees_dataset.json')), true);
        dd($dados);

        return response()->json($dados);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'sexo' => 'required|string|max:10',
            'cargo' => 'required|string|max:100',
            'salario' => 'required|numeric',
            'pais' => 'required|string|max:100',
            'projetos' => 'required|integer|min:0',
        ]);

        $file = storage_path('app/employees_dataset.json');
        $employees = [];

        if (file_exists($file)) {
            $employees = json_decode(file_get_contents($file), true) ?? [];
        }

        $employees[] = $data;

        file_put_contents($file, json_encode($employees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json($data['id'], 201);
    }

    public function getTopCountries()
    {
        $dados = json_decode(file_get_contents(storage_path('app/employees_dataset.json')), true);

        $topPaises = [];
        foreach ($dados as $employee) {
            $country = $employee['country'];
            if (!isset($topPaises[$country])) {
                $topPaises[$country] = 0;
            }
            $topPaises[$country]++;
        }

        arsort($topPaises);
        return response()->json(array_slice($topPaises, 0, 5), 200);
    }

    public function getAvgSalaryByGroup(Request $request){
        $dados = json_decode(file_get_contents(storage_path('app/employees_dataset.json')), true);

        $salariosPor = [];
        foreach ($dados as $employee) {
            $valor = $employee[$request->input('by')];
            if (!isset($salariosPor[$valor])) {
                $salariosPor[$valor] = ['total' => 0, 'count' => 0];
            }
            $salariosPor[$valor]['total'] += $employee['salary'];
            $salariosPor[$valor]['count']++;
        }

        $mediaSalarios = [];
        foreach ($salariosPor as $valor => $data) {
            $mediaSalarios[$valor] = $data['count'] > 0 ? $data['total'] / $data['count'] : 0;
        }

        return response()->json($mediaSalarios, 200);
    }


    public function getQntdEmployeesByRoles()
    {
        $dados = json_decode(file_get_contents(storage_path('app/employees_dataset.json')), true);

        $quantidadePorCargo = [];
        foreach ($dados as $employee) {
            $cargo = $employee['role'];
            if (!isset($quantidadePorCargo[$cargo])) {
                $quantidadePorCargo[$cargo] = 0;
            }
            $quantidadePorCargo[$cargo]++;
        }

        return response()->json($quantidadePorCargo, 200);
    }
}