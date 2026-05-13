<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\AI\StockAnalysisAgent;
use App\Http\Controllers\Controller;
use App\Http\Resources\ScreeningResultResource;
use App\Models\ScreeningCriteria;
use App\Models\ScreeningResult;
use App\Services\StockScreenerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    public function __construct(
        private readonly StockScreenerService $screener,
        private readonly StockAnalysisAgent $analyzer
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = ScreeningResult::query();

        if ($userId = $request->query('user_id')) {
            $query->forUser($userId);
        }

        $results = $query->latest()->paginate(20);

        return response()->json([
            'data' => ScreeningResultResource::collection($results),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'total' => $results->total(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $result = ScreeningResult::with('user')->find((int) $id);

        if (!$result) {
            return response()->json(['error' => 'Result not found'], 404);
        }

        return response()->json(['data' => new ScreeningResultResource($result)]);
    }

    public function run(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'criteria' => 'nullable|array|min:1',
            'criteria.*.field' => 'required_with:criteria|string',
            'criteria.*.operator' => 'required_with:criteria|in:gt,gte,lt,lte,eq,neq,between',
            'criteria.*.value' => 'required_with:criteria|numeric',
            'criteria.*.value_to' => 'nullable|numeric',
            'criteria.*.group_name' => 'nullable|string',
            'criteria.*.condition' => 'nullable|in:and,or',
            'criteria_id' => 'nullable|exists:screening_criteria,id',
            'user_id' => 'nullable|exists:users,id',
            'analyze' => 'nullable|boolean',
        ]);

        $criteria = null;

        if (!empty($validated['criteria_id'])) {
            $stored = ScreeningCriteria::find($validated['criteria_id']);
            if (!$stored) {
                return response()->json(['error' => 'Stored criteria not found'], 404);
            }
            $criteria = $stored->criteria_data ?? [];
        } elseif (!empty($validated['criteria'])) {
            $criteria = $validated['criteria'];
        }

        if (empty($criteria)) {
            return response()->json(['error' => 'Criteria or criteria_id is required'], 422);
        }

        $result = $this->screener->screen($criteria, $validated['user_id'] ?? null);

        if ($validated['analyze'] ?? false) {
            $result->ai_analysis = $this->analyzer->analyzeStocks($result);
            $result->save();
        }

        return response()->json([
            'message' => 'Screening completed',
            'data' => new ScreeningResultResource($result),
        ], 201);
    }

    public function analyze(string $id): JsonResponse
    {
        $result = ScreeningResult::find((int) $id);

        if (!$result) {
            return response()->json(['error' => 'Result not found'], 404);
        }

        $result->ai_analysis = $this->analyzer->analyzeStocks($result);
        $result->save();

        return response()->json([
            'message' => 'Analysis completed',
            'data' => ['analysis' => $result->ai_analysis],
        ]);
    }

    public function storeCriteria(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'criteria' => 'required|array|min:1',
            'criteria.*.field' => 'required|string',
            'criteria.*.operator' => 'required|in:gt,gte,lt,lte,eq,neq,between',
            'criteria.*.value' => 'required|numeric',
            'criteria.*.value_to' => 'nullable|numeric',
            'criteria.*.group_name' => 'nullable|string',
            'criteria.*.condition' => 'nullable|in:and,or',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $criteria = ScreeningCriteria::create([
            'user_id' => $validated['user_id'] ?? null,
            'name' => $validated['name'],
            'criteria_data' => $validated['criteria'],
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Criteria stored successfully',
            'data' => [
                'id' => $criteria->id,
                'name' => $criteria->name,
                'criteria' => $criteria->criteria_data,
                'created_at' => $criteria->created_at,
            ],
        ], 201);
    }

    public function listCriteria(Request $request): JsonResponse
    {
        $query = ScreeningCriteria::query();

        if ($userId = $request->query('user_id')) {
            $query->forUser($userId);
        }

        $criteria = $query->latest()->paginate(20);

        return response()->json([
            'data' => $criteria->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'criteria' => $c->criteria_data,
                'is_active' => $c->is_active,
                'created_at' => $c->created_at,
            ]),
            'meta' => [
                'current_page' => $criteria->currentPage(),
                'last_page' => $criteria->lastPage(),
                'total' => $criteria->total(),
            ],
        ]);
    }

    public function showCriteria(string $id): JsonResponse
    {
        $criteria = ScreeningCriteria::find((int) $id);

        if (!$criteria) {
            return response()->json(['error' => 'Criteria not found'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $criteria->id,
                'name' => $criteria->name,
                'criteria' => $criteria->criteria_data,
                'is_active' => $criteria->is_active,
                'created_at' => $criteria->created_at,
                'updated_at' => $criteria->updated_at,
            ],
        ]);
    }

    public function updateCriteria(Request $request, string $id): JsonResponse
    {
        $criteria = ScreeningCriteria::find((int) $id);

        if (!$criteria) {
            return response()->json(['error' => 'Criteria not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'criteria' => 'sometimes|array|min:1',
            'criteria.*.field' => 'required_with:criteria|string',
            'criteria.*.operator' => 'required_with:criteria|in:gt,gte,lt,lte,eq,neq,between',
            'criteria.*.value' => 'required_with:criteria|numeric',
            'criteria.*.value_to' => 'nullable|numeric',
            'criteria.*.group_name' => 'nullable|string',
            'criteria.*.condition' => 'nullable|in:and,or',
            'is_active' => 'sometimes|boolean',
        ]);

        $criteria->fill(array_filter($validated))->save();

        return response()->json([
            'message' => 'Criteria updated successfully',
            'data' => [
                'id' => $criteria->id,
                'name' => $criteria->name,
                'criteria' => $criteria->criteria_data,
                'is_active' => $criteria->is_active,
                'updated_at' => $criteria->updated_at,
            ],
        ]);
    }

    public function deleteCriteria(string $id): JsonResponse
    {
        $criteria = ScreeningCriteria::find((int) $id);

        if (!$criteria) {
            return response()->json(['error' => 'Criteria not found'], 404);
        }

        $criteria->delete();

        return response()->json(['message' => 'Criteria deleted successfully']);
    }
}
