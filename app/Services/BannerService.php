<?php

namespace App\Services;

use App\Models\Banner;
use App\Repositories\BannerRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BannerService
{
    public function __construct(
        protected BannerRepository $bannerRepository,
    ) {
    }

    /**
     * Paginate banners.
     */
    public function paginate($perPage = 10, $with = [], $withCount = [], $search = '', $status = null)
    {
        return $this->bannerRepository->paginate($perPage, $with, $withCount, $search, $status);
    }

    /**
     * Create a new banner.
     */
    public function create(array $data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $data['image']->store('banners', 'public');
        }

        return $this->bannerRepository->create($data);
    }

    /**
     * Update an existing banner.
     */
    public function update(Banner $banner, array $data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Delete old image if it exists
            $banner->deleteImage();
            $data['image'] = $data['image']->store('banners', 'public');
        }

        return $this->bannerRepository->update($banner, $data);
    }

    /**
     * Delete a banner.
     */
    public function delete(Banner $banner)
    {
        return $this->bannerRepository->delete($banner);
    }

    /**
     * Find a banner by ID.
     */
    public function findById($id, $with = [], $withCount = [])
    {
        return $this->bannerRepository->findById($id, $with, $withCount);
    }

    /**
     * Get all banners.
     */
    public function getAll(array $with = [], array $withCount = [], $status = null)
    {
        return $this->bannerRepository->getAll($with, $withCount, $status);
    }
}
