<?php

namespace App\Http\Controllers;
//use OpenApi\Attibutes as OA;

/**
 * @OA\OpenApi(
 * @OA\Info(
 *     version="1.0.0",
 *     title="Documentacion de API Desarrolloda por Steve Enedicto Madrid Chavez",
 *      description="API Desarrolloda por Steve Enedicto Madrid Chavez, para la Universidad Francisco Gavidia",
 *      @OA\Contact(
 *          email="ia.stevemadrid@ufg.edu.sv"
 *      ),
 *      @OA\License(
 *      name="Apache 2.0",
 *      url="http://www.apache.org/license/LICENSE-2.0.html"
 *      )
 * )
 * )
 * 
 * 
 * @OA\Server(
 *   url="http://localhost:8000/",
 *   description="Servidor local de desarrollo"
 * )
 * 
 * @OA\Server(
 *   url="http://testing.ejemplo.com/",
 *   description="Servidor para pruebas"
 * )
 * 
 * @OA\Server(
 *   url="http://semc.ejemplo.com/",
 *   description="Servidor de Produccion"
 * )
 * 
 * @OA\SecurityScheme(
 *   securityScheme="bearerAuth",
 *   type="http",
 *   scheme="bearer",
 *   name="Authorization",
 *   in="header"
 * )
 * 
 * @OA\Tag(
 *   name="Zonas",
 *   description="Proyecto de desarrollo de Api para mantenimiento de tabla de BD catalogos especificamente para la tabla zona"
 * )
 */
abstract class Controller
{
    //
}
