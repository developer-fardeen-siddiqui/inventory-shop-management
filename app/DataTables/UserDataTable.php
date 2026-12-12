<?php
namespace App\DataTables;
use App\Enums\StatusEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UserDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param  QueryBuilder  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $user = auth()->user();
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                if (!isset($row->status)) {
                    return 'N/A';
                }
                $status = $row->status instanceof StatusEnum
                    ? $row->status
                    : StatusEnum::tryFrom((int) $row->status);

                return $status
                    ? '<span class="badge bg-' . $status->color() . '">' . $status->label() . '</span>'
                    : 'N/A';
            })->filterColumn('status', function ($query, $status) {
                $status = strtolower($status);
                if ($status == config('constants.active_status_name')) {
                    $query->where('status', config('constants.active_status_value'));
                }
                if ($status == config('constants.in_active_status_name')) {
                    $query->where('status', config('constants.in_active_status_value'));
                }
            })->addColumn('profile_pic', function ($row) {
                if (!empty($row->profile_pic)) {
                    $profilePic = asset('storage/profile_images/' . $row->profile_pic);
                    return '<img src="' . e($profilePic) . '" alt="' . e($row->name) . '" width="44" height="44" class="rounded-circle object-fit-cover" />';
                }

                $initials = strtoupper(substr($row->name ?? 'U', 0, 2));
                return '<div class="profile-avatar">' . e($initials) . '</div>';
            })->rawColumns(['profile_pic', 'status'])
            ->addColumn('role', function ($row) {
                return  isset($row->roles->first()->name) ? ucwords($row->roles->first()->name) : "N/A";
            })->addColumn('action', function ($row) use ($user) {
                $editRoute = $user->can('user-edit') ? route('admin.users.edit', encrypt($row->id)) : '';
                $deleteRoute = $user->can('user-delete') ? route('admin.users.destroy', encrypt($row->id)) : '';
                $viewRoute = $user->can('user-show') ? route('admin.users.show', encrypt($row->id)) : '';
                return view('admin.layouts.partials.dataTable-action-button', compact('editRoute', 'deleteRoute', 'viewRoute'));
            })
            ->setRowId('id');
    }

    /**
     * Get query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->with('roles:name')
            ->orderBy('id', 'ASC');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        $userCreate = auth()->user()->can('user-create');
        $dataTable = $this->builder()
            ->setTableId('users')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom("<'dt-buttons-wrapper'B><'search-bar-wrapper'lf>r<'table-wrapper yajra-table-custom-class table-responsive'tr><'pagination-wrapper'p>")
            ->orderBy(1);
        $buttons = [];
        if ($userCreate) {
            $buttons[] = Button::make('add')
                ->attr(['class' => 'btn text-center btn-primary'])
                ->text(__('labels.create_user'));
        }
        $dataTable->buttons($buttons);
        return $dataTable
            ->parameters([
                'processing' => false,
                'language' => [
                    'searchPlaceholder' => __('labels.search'),
                    'lengthMenu' => 'Show _MENU_ entries',
                ],
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title(__('labels.id'))
                ->width(50)
                ->addClass('text-center'),
            Column::make('profile_pic')->title(__('labels.profile_pic')),
            Column::make('name')->title(__('labels.name')),
            Column::make('email')->title(__('labels.email')),
            Column::make('phone_no')->title(__('labels.phone_number')),
            Column::make('role')->title(__('labels.role')),
            Column::make('status')->title(__('labels.status')),
            Column::computed('action')->title(__('labels.action'))
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get filename for export.
     */
    protected function filename(): string
    {
        return 'User_' . date('YmdHis');
    }
}
