<?php

class connectTable
{
    private mysqli $link;

    public function connectTable(): mysqli
    {
        $this->link = mysqli_connect('db', 'recipe_user', 'recipe_pass_local', 'recipe_app');

        if (!$this->link) {
            // 要検討：だめだった時の処理をチャッピーと相談して決めたい。テーブル設定はあらかじめ決めるから考慮は不要？
            echo 'error::' . mysqli_connect_error();
        }
            return $this->link;
    }

    public function closeTable()
    {
        $this->link->close();
    }
}
