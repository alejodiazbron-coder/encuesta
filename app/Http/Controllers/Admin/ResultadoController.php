<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Encuesta;
use App\Models\Respuesta;
use Illuminate\Http\Request;

class ResultadoController extends Controller
{
    //
    public function index(Request $request)
    {
        $encuestaActiva = Encuest::where('estado',true)->first();
        
        if($encuestaActiva === false)
          return back()->with('error','No hay ninguna encuesta activa.');
    
        

        $respuesta = $encuestaActiva->respuestas()->latest()->get();
        $TotalEncuesta = $respuestas->count();

        $preguntas=[

          'p1' => [
               'Excelente',
               'buena',
          ],
          'p2'  => [
               'Excelente',
               'buena',
          ],

          'p3' => [
               'Excelente',
               'buena',
          ],
          'p4' => [
               'Excelente',
               'sastifecho',
          ],
          'p5' => [
               'Excelente',
               'si',
          ],
          'p6' => [
               'Excelente',
               'si',
          ],
          'p7' => [
               'Excelente',
               'Probablamente si',
          ],
          'p8' => [
               'Excelente',
               'si',
          ],

         ];

          $respuestasPositiva = 0;
          $respuestasNegativa = 0;
          $totalRespuestas = 0;

          /* 
        |-------------------------------------------------------------------------- 
        | Contadores por pregunta 
        |-------------------------------------------------------------------------- 
        */ 
 
        $resultadosPreguntas = []; 
 
        foreach ($preguntas as $pregunta) { 
 
            $positivasPregunta = 0; 
            $negativasPregunta = 0; 
 
            foreach ($respuestas as $respuesta) { 
 
                $valor = $respuesta->$pregunta; 
 
                /* 
                |-------------------------------------------------------------------------- 
                | Verificar que exista una respuesta 
                |-------------------------------------------------------------------------- 
                */ 
 
                if ($valor !== null && $valor !== '') { 
 
                    $totalRespuestas++; 
 
                    /* 
                    |-------------------------------------------------------------------------- 
                    | Determinar si es positiva o negativa 
                    |-------------------------------------------------------------------------- 
                    */ 
 
                    if (in_array( 
                        $valor, 
                        $positivas[$pregunta] 
                    )) { 
 
                        $respuestasPositivas++; 
                        $positivasPregunta++; 
                    } else { 
 
                        $respuestasNegativas++; 
                        $negativasPregunta++; 
                    } 
                } 
            } 
 
            /* 
            |-------------------------------------------------------------------------- 
            | Porcentaje de satisfacción de la pregunta 
            |-------------------------------------------------------------------------- 
            */ 
 
            $totalPregunta = 
                $positivasPregunta + 
                $negativasPregunta; 
 
            $porcentajePregunta = $totalPregunta > 0 
                ? round( 
                    ($positivasPregunta / $totalPregunta) * 100 
                ) 
                : 0; 
 
            /* 
            |-------------------------------------------------------------------------- 
            | Guardar resultado de la pregunta 
            |-------------------------------------------------------------------------- 
            */ 
 
            $resultadosPreguntas[$pregunta] = [ 
 
                'positivas' => $positivasPregunta, 
 
                'negativas' => $negativasPregunta, 
 
                'total' => $totalPregunta, 
 
                'porcentaje' => $porcentajePregunta, 
            ]; 
        } 
 
        /* 
        |-------------------------------------------------------------------------- 
        | Porcentaje general de satisfacción 
        |-------------------------------------------------------------------------- 
        */ 
 
        $satisfaccion = $totalRespuestas > 0 
            ? round( 
                ($respuestasPositivas / $totalRespuestas) * 100 
            ) 
            : 0; 
 
        /* 
        |-------------------------------------------------------------------------- 
        | Evaluación general 
        |-------------------------------------------------------------------------- 
        */ 
 
        if ($satisfaccion >= 90) { 
 
            $evaluacionGeneral = 'Excelente'; 
        } elseif ($satisfaccion >= 80) { 
 
            $evaluacionGeneral = 'Buena'; 
        } elseif ($satisfaccion >= 70) { 
 
            $evaluacionGeneral = 'Regular'; 
        } else { 
 
            $evaluacionGeneral = 'Deficiente'; 
        } 
 
        /* 
        |-------------------------------------------------------------------------- 
        | Nombres de las preguntas 
        |-------------------------------------------------------------------------- 
        */ 
 
        $textosPreguntas = [ 
 
            'p1' => '¿Qué tan satisfecho estás con la calidad educativa?', 
 
            'p2' => '¿Cómo calificas el desempeño de los docentes?', 
 
            'p3' => '¿Cómo calificas las instalaciones?', 
 
            'p4' => '¿Qué tan satisfecho estás con los laboratorios?', 
 
            'p5' => '¿La atención administrativa es adecuada?', 
 
            'p6' => '¿Te sientes seguro dentro de la institución?', 
 
            'p7' => '¿Recomendarías estudiar en el CECyTE?', 
 
            'p8' => '¿Las actividades extracurriculares son suficientes?', 
        ]; 
 
        /* 
        |-------------------------------------------------------------------------- 
        | Enviar información a la vista 
        |-------------------------------------------------------------------------- 
        */ 
 
        return view( 
            'admin.resultados.index', 
            compact( 
 
                'encuestaActiva', 
 
                'respuestas', 
 
                'totalEncuestas', 
 
                'totalRespuestas', 
 
                'respuestasPositivas', 
 
                'respuestasNegativas', 
 
                'satisfaccion', 
 
                'evaluacionGeneral', 
 
                'resultadosPreguntas', 
 
                'textosPreguntas' 
            ) 
        );


     }  

}
