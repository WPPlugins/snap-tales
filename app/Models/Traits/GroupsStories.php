<?php

declare(strict_types=1);

namespace BeycanPress\SnapTales\Models\Traits;

trait GroupsStories
{
    /**
     * Prefix the story columns are aliased with in the story queries, so that
     * they cannot collide with the box columns selected next to them.
     * @var string
     */
    private string $storyColumnPrefix = 'story_';

    /**
     * Folds the flat rows of a story query into one row per box.
     *
     * The queries return one row per story instead of aggregating them in SQL,
     * because JSON_ARRAYAGG only exists on MariaDB 10.5+ and MySQL 5.7.22+ and
     * silently fails the whole query below those. The rows are folded back into
     * the shape the callers already expect, a "stories" column holding the JSON
     * array of the box's stories.
     *
     * @param array<mixed> $rows
     * @return array<mixed>
     */
    protected function groupStories(array $rows): array
    {
        $boxes = [];

        foreach ($rows as $row) {
            /** @var array<string,mixed> $row */

            // A query replaced through one of the query filters may aggregate
            // the stories itself, in which case the row is already shaped.
            if (array_key_exists('stories', $row)) {
                $boxes[intval($row['id'])] = $row;
                continue;
            }

            $box = [];
            $story = [];

            foreach ($row as $column => $value) {
                if (str_starts_with($column, $this->storyColumnPrefix)) {
                    $story[substr($column, strlen($this->storyColumnPrefix))] = $value;
                } else {
                    $box[$column] = $value;
                }
            }

            $boxId = intval($box['id']);

            if (!isset($boxes[$boxId])) {
                $boxes[$boxId] = array_merge($box, ['stories' => []]);
            }

            // The story columns are all null when the left join matched no
            // story for the box, and there is nothing to append for it.
            if (isset($story['id'])) {
                $boxes[$boxId]['stories'][] = $this->castStory($story);
            }
        }

        // The callers read the last story of every box, so a box that ended up
        // without any story has to be dropped rather than handed over empty.
        $boxes = array_filter($boxes, fn (array $box): bool => [] !== $box['stories']);

        return array_values(array_map(fn (array $box): array => $this->encodeStories($box), $boxes));
    }

    /**
     * wpdb returns every column as a string while the Story type is strictly
     * typed, so the numeric columns have to be restored before encoding.
     *
     * @param array<string,mixed> $story
     * @return array<string,mixed>
     */
    private function castStory(array $story): array
    {
        return array_merge($story, [
            'id' => intval($story['id']),
            'likes' => intval($story['likes'] ?? 0),
            'userId' => intval($story['userId'] ?? 0),
            'status' => intval($story['status'] ?? 1),
            'parentId' => isset($story['parentId']) ? intval($story['parentId']) : null,
        ]);
    }

    /**
     * @param array<string,mixed> $box
     * @return array<string,mixed>
     */
    private function encodeStories(array $box): array
    {
        if (is_array($box['stories'])) {
            $box['stories'] = wp_json_encode($box['stories']) ?: '[]';
        }

        return $box;
    }
}
