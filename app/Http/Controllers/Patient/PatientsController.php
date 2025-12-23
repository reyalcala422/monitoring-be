<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StorePatient;
use App\Http\Requests\Patient\UpdatePatient;
use App\Models\Patien\PatientInfos;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Inertia\Inertia;

class PatientsController extends Controller
{
    //
    public function store(StorePatient $request)
    {
        $patient = PatientInfos::create([
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'ward' => $request->ward,
            // 'status' => $request->status ?? 'bill'
        ]);
        return response()->json([
            'message' => 'Patient created successfully',
            'data' => $patient,
        ], 201);
    }

    public function index(Request $request)
    {
        $patients = PatientInfos::where('user_id', $request->user()->id)->get();
        return response()->json([
            'count' => $patients->count(),
            'data' => $patients,
        ], 200);
    }

    public function allPatients()
    {
        $patients = PatientInfos::all();
        return response()->json([
            'count' => $patients->count(),
            'data' => $patients,
        ], 200);
    }   

    public function update(UpdatePatient $request, $id)
    {
        $patient = PatientInfos::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found'
            ], 404);
        }
        $patient->update($request->validated());
        return response()->json([
            'message' => 'Patient updated successfully',
            'data' => $patient
        ], 200);
    }

    public function adminUpdate(UpdatePatient $request, $id)
    {
        $patient = PatientInfos::where('id', $id)->firstOrFail();
        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found'
            ], 404);
        }
        $patient->update($request->validated());
        return response()->json([
            'message' => 'Patient updated successfully',
            'data' => $patient
        ], 200);
    }


    public function destroy(Request $request, $id)
    {
        $patient = PatientInfos::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();
        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found'
            ], 404);
        }
        $patient->delete();
        return response()->json([
            'message' => 'Patient deleted successfully'
        ], 200);
    }

    public function adminDestroy(Request $request, $id)
    {
        $patient = PatientInfos::where('id', $id)->firstOrFail();
        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found'
            ], 404);
        }
        $patient->delete();
        return response()->json([
            'message' => 'Patient deleted successfully'
        ], 200);
    }

    public function patientBillStatus()
    {
        $patient = PatientInfos::where('status', 'bill')->get();
        return response()->json([
            'count' => $patient->count(),
            'data' => $patient,
        ], 200);
    }

    public function patientDischargeStatus()
    {
        $patient = PatientInfos::where('status', 'discharge')->get();
        return response()->json([
            'count' => $patient->count(),
            'data' => $patient,
        ], 200);
    }
}
