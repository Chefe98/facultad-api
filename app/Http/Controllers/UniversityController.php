<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class UniversityController extends Controller
{
    private function getJsonData(string $filename)
    {
        $path = public_path($filename);
        if (!file_exists($path)) {
            abort(404, "File not found: {$filename}");
        }
        return json_decode(file_get_contents($path), true);
    }

    // 🔹 Todas las instituciones
    public function institutions(): JsonResponse
    {
        $data = $this->getJsonData('institutions.json');
        $result = array_map(function ($inst) {
            return [
                'name' => $inst['name'],
                'acronym' => $inst['acronym'],
                'street' => $inst['street'],
                'city' => $inst['city'],
                'province' => $inst['province'],
                'phone' => $inst['phone'],
            ];
        }, $data['institutions']);

        return response()->json(array_values($result), 200, [], JSON_PRETTY_PRINT);
    }

    // 🔹 Todas las carreras
    public function careers(): JsonResponse
    {
        $careersData = $this->getJsonData('careers.json');

        $result = array_map(function ($career) {
            return [
                'name' => $career['name']
            ];
        }, $careersData['careers']);

        return response()->json(array_values($result), 200, [], JSON_PRETTY_PRINT);
    }

    // 🔹 Instituciones que dictan una carrera
    public function institutionsByCareer($id): JsonResponse
    {
        $careersData = $this->getJsonData('careers.json');
        $institutionsData = $this->getJsonData('institutions.json');

        $career = collect($careersData['careers'])->firstWhere('id', (int)$id);
        if (!$career) {
            abort(404, "Career not found");
        }

        $relatedInstitutions = array_filter($institutionsData['institutions'], function ($inst) use ($career) {
            return in_array($inst['id'], $career['institutions']);
        });

        $institutionsClean = array_map(function ($inst) {
            return [
                'name' => $inst['name'],
                'acronym' => $inst['acronym'],
                'street' => $inst['street'],
                'city' => $inst['city'],
                'province' => $inst['province'],
                'phone' => $inst['phone'],
            ];
        }, $relatedInstitutions);

        return response()->json([
            'career' => $career['name'],
            'institutions' => array_values($institutionsClean)
        ], 200, [], JSON_PRETTY_PRINT);
    }

    // 🔹 Una institución con sus carreras
    public function institutionWithCareers($id): JsonResponse
    {
        $institutionsData = $this->getJsonData('institutions.json');
        $careersData = $this->getJsonData('careers.json');

        $institution = collect($institutionsData['institutions'])->firstWhere('id', (int)$id);
        if (!$institution) {
            abort(404, "Institution not found");
        }

        $relatedCareers = array_filter($careersData['careers'], function ($career) use ($id) {
            return in_array((int)$id, $career['institutions']);
        });

        $careersClean = array_map(function ($career) {
            return [
                'name' => $career['name']
            ];
        }, $relatedCareers);

        $institutionClean = [
            'name' => $institution['name'],
            'acronym' => $institution['acronym'],
            'street' => $institution['street'],
            'city' => $institution['city'],
            'province' => $institution['province'],
            'phone' => $institution['phone'],
            'careers' => array_values($careersClean)
        ];

        return response()->json($institutionClean, 200, [], JSON_PRETTY_PRINT);
    }
}
