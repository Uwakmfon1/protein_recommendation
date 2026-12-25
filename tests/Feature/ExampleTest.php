<?php

it('returns a successful health check response', function () {
    $response = $this->get('/up');

    $response->assertStatus(200);
});
