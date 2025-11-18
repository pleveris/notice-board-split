<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserGroupRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserGroupRepository::class)]
class UserGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 128, unique: true)]
    private string $name;

    /**
     * @var Collection<int, UserGroupMembership>
     */
    #[ORM\OneToMany(mappedBy: 'userGroup', targetEntity: UserGroupMembership::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $memberships;

    public function __construct()
    {
        $this->memberships = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, UserGroupMembership>
     */
    public function getMemberships(): Collection
    {
        return $this->memberships;
    }

    /**
     * @param Collection<int, UserGroupMembership> $memberships
     */
    public function setMemberships(Collection $memberships): static
    {
        foreach ($memberships as $membership) {
            if (!$this->memberships->contains($membership)) {
                $this->memberships->add($membership);
                $membership->setUserGroup($this);
            }
        }

        return $this;
    }

    public function addMembership(UserGroupMembership $membership): static
    {
        if (!$this->memberships->contains($membership)) {
            $this->memberships->add($membership);
            $membership->setUserGroup($this);
        }

        return $this;
    }

    public function removeMembership(UserGroupMembership $membership): static
    {
        if ($this->memberships->removeElement($membership)) {
            // set the owning side to null (unless already changed)
            if ($membership->getUserGroup() === $this) {
                $membership->setUserGroup(null);
            }
        }

        return $this;
    }
}
