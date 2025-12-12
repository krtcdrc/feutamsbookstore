@extends('layouts.app')
<h2>All Notes</h2>

@foreach ($notes as $note)
    <p>{{ $note->content }}</p>
@endforeach
