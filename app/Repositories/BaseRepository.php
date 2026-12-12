<?php

namespace App\Repositories;

use App\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    protected $pagination;

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->pagination = config('constants.default_pagination');
    }

    /**
     * function to add the data in database
     *
     * @param array $data
     * @return mixed
     */
    public function addData(array $data)
    {
        return  $this->model::create($data);
    }

    /**
     * function to update the data in the database
     *
     * @param string $id
     * @param array $updatedData
     * @return mixed
     */
    public function updateData(string $id, array $updatedData)
    {
        $data = $this->model::findOrFail($id);
        $data->update($updatedData);
        return $data;
    }

    /**
     * function to get the data by Id
     *
     * @param string $id
     * @return mixed
     */
    public function getDataById(string $id)
    {
        return $this->model::find($id);
    }

    /**
     * function to get all the data from datatbase
     *
     * @return mixed
     */
    public function getAllData()
    {
        return $this->model::paginate($this->pagination);
    }

    /**
     * function to delete the data by Id
     *
     * @param string $id
     * @return mixed
     */
    public function deleteData(string $id)
    {
        $data = $this->model::find($id);
        $data->delete();
        return $data;
    }

    /**
     * function to get the data from the request
     *
     * @param mixed $request
     * @return mixed
     */
    public function getDataFromRequest($request)
    {
        return $request->only([]);
    }

    /**
     * function to get the data of the basis of filter passed
     *
     * @param array $filters
     * @param bool $paginate
     * @return mixed
     */
    public function getDataOnBasisOfFilter(array $filters, bool $paginate = true)
    {
        $query = $this->model::query();
        foreach ($filters as $key => $value) {
            $query->where($key, $value);
        }

        return $paginate ? $query->paginate($this->pagination) : $query->get();
    }

    /**
     * function to get the data on the basis of the translation
     *
     * @param string $languageId
     * @return object
     */
    public function getDataWithTranslationRelationShip($languageId, $filterData = [])
    {
        return $this->model::with(
            ['label.translations' => function ($query) use ($languageId) {
                $query->where('language_id', $languageId);
                }
            ]
        )->paginate($this->pagination);
    }

    /**
     * Restore a soft-deleted record by its ID.
     *
     * @param int $id The ID of the record to restore.
     * @return mixed The restored record.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the record is not found.
     */
    public function getRestoreData($id)
    {
        $data = $this->model::onlyTrashed()->findOrFail($id);
        $data->restore();
        return $data;
    }

    /**
     * Permanently delete a soft-deleted record by its ID.
     *
     * @param int $id The ID of the record to force delete.
     * @return mixed The deleted record.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If the record is not found.
     */
    public function permanentDeleteData($id)
    {
        $data = $this->model::onlyTrashed()->findOrFail($id);
        $data->forceDelete();
        return $data;
    }

    /**
     * Retrieve all soft-deleted records from the trash.
     *
     * @return \Illuminate\Database\Eloquent\Collection The collection of soft-deleted records.
     */
    public function getTrashData()
    {
        return $this->model::onlyTrashed()->get();
    }
}
