<?php

declare(strict_types=1);

namespace BeycanPress\SnapTales\Models;

use BeycanPress\SnapTales\Models\Traits\GroupsStories;

final class AdminStoryBox extends AbstractStoryBox
{
    use GroupsStories;

    /**
     * @var AdminStory
     */
    public AdminStory $storyModel;

    /**
     * @return void
     */
    public function __construct()
    {
        parent::__construct('admin');
        $this->storyModel = new AdminStory();
    }

    /**
     * @return array<mixed>
     */
    public function getWithStories(): array
    {
        $query = "SELECT
            sb.*,
            s.id AS story_id,
            s.userId AS story_userId,
            s.parentId AS story_parentId,
            s.externalURL AS story_externalURL,
            s.mediaURL AS story_mediaURL,
            s.likes AS story_likes,
            s.status AS story_status,
            s.showUntil AS story_showUntil,
            s.updatedAt AS story_updatedAt,
            s.createdAt AS story_createdAt
        FROM
            {$this->tableName} sb
        LEFT JOIN
            {$this->storyModel->tableName} s ON sb.id = s.parentId
        WHERE sb.status = 1 AND s.status = 1
        AND (s.showUntil IS NULL OR s.showUntil >= NOW())
        ORDER BY s.createdAt ASC;";

        /** @var array<mixed> $rows */
        $rows = $this->getResults($query, ARRAY_A);

        return $this->groupStories($rows);
    }
}
