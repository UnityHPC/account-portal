<?php

use PHPUnit\Framework\Attributes\DataProvider;
use UnityWebPortal\lib\UnityGithub;

class UnityGithubTest extends UnityWebPortalTestCase
{
    public static function providerTestGetGithubKeys()
    {
        return [
            # empty
            ["", []],
            # nonexistent user
            ["asdfkljhasdflkjashdflkjashdflkasjd", []],
            # user with no keys
            ["sheldor1510", []],
            # regular user
            [
                "simonLeary42",
                [
                    "sk-ssh-ed25519@openssh.com AAAAGnNrLXNzaC1lZDI1NTE5QG9wZW5zc2guY29tAAAAIHny+H1YtAqqEnJ1GBBBzqMyx9L5dg0oO00lA1wxBmsSAAAABHNzaDo=",
                    "sk-ssh-ed25519@openssh.com AAAAGnNrLXNzaC1lZDI1NTE5QG9wZW5zc2guY29tAAAAILepF2TNRmt4akVYOC8SwaH+yDYKrRd5jY1snylMRcrgAAAABHNzaDo=",
                    "ecdsa-sha2-nistp256 AAAAE2VjZHNhLXNoYTItbmlzdHAyNTYAAAAIbmlzdHAyNTYAAABBBBaYfDCYAsy5RQ9Tw29W09lNjd1iKKXjxBmRTLSQbaxV/JNR5oD1SbV6loD2HoQ5M5xO4Cx1pgQA66A/wM2NJJY=",
                ],
            ],
        ];
    }

    #[DataProvider("providerTestGetGithubKeys")]
    public function testGetGithubKeys(string $username, array $expected)
    {
        $GITHUB = new UnityGithub();
        $this->assertEquals($expected, $GITHUB->getSshPublicKeys($username));
    }
}
