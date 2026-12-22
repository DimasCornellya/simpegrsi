<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

abstract class EmployeeDeductionController extends Controller
{
    /**
     * @return array{model: class-string<Model>, amount: string, amountLabel: string, option: array{model: class-string<Model>, id: string, name: string, amount: string, label: string}, optionRelation: string, permission: string}
     */
    abstract protected function config(): array;

    public function index(): Response
    {
        $config = $this->config();
        $model = $config['model'];
        $option = $config['option'];
        $filterField = $option['id'];
        Gate::authorize('viewAny', $model);
        $filters = request()->validate([
            'no_induk' => ['nullable', 'string', 'exists:pegawai,no_induk'],
            $filterField => ['nullable', 'integer', 'exists:'.$this->table($option['model']).','.$option['id']],
        ]);

        return Inertia::render('DeductionPegawai/Index', [
            'records' => $model::query()
                ->with(['pegawai:no_induk,nama_lengkap', $config['optionRelation']])
                ->when($filters['no_induk'] ?? null, fn ($query, $value) => $query->where('no_induk', $value))
                ->when($filters[$filterField] ?? null, fn ($query, $value) => $query->where($filterField, $value))
                ->orderByDesc((new $model)->getKeyName())
                ->get()
                ->map(fn (Model $record) => [
                    ...$record->toArray(),
                    'pegawai_nama' => $record->pegawai?->nama_lengkap,
                    'opsi_nama' => $record->{$config['optionRelation']}?->{$option['name']},
                ]),
            'filters' => ['no_induk' => $filters['no_induk'] ?? '', $filterField => $filters[$filterField] ?? ''],
            'employees' => Pegawai::query()->orderBy('nama_lengkap')->get(['no_induk', 'nama_lengkap']),
            'options' => $option['model']::query()->orderBy($option['name'])->get([$option['id'], $option['name'], $option['amount']]),
            'amountField' => $config['amount'],
            'amountLabel' => $config['amountLabel'],
            'optionLabel' => $option['label'],
            'optionIdField' => $option['id'],
            'optionNameField' => $option['name'],
            'optionAmountField' => $option['amount'],
            'filterField' => $filterField,
            'endpoint' => '/'.request()->path(),
            'idField' => (new $model)->getKeyName(),
            'can' => [
                'create' => request()->user()->can('create', $model),
                'update' => request()->user()->can('update_'.$config['permission']),
                'delete' => request()->user()->can('delete_'.$config['permission']),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $config = $this->config();
        Gate::authorize('create', $config['model']);
        $config['model']::create($request->validate($this->rules($config)));

        return back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $config = $this->config();
        $record = $config['model']::findOrFail($id);
        Gate::authorize('update', $record);
        $record->update($request->validate($this->rules($config)));

        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $config = $this->config();
        $record = $config['model']::findOrFail($id);
        Gate::authorize('delete', $record);
        $record->delete();

        return back();
    }

    private function rules(array $config): array
    {
        return [
            'no_induk' => ['required', 'exists:pegawai,no_induk'],
            $config['option']['id'] => ['required', 'integer', 'exists:'.$this->table($config['option']['model']).','.$config['option']['id']],
            $config['amount'] => ['required', 'integer', 'min:0'],
        ];
    }

    private function table(string $model): string
    {
        return (new $model)->getTable();
    }
}
