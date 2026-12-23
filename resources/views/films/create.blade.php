<x-layout title="Add new film">
  <h1>Add a new film</h1>
 

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
  <form method="POST" action="/films/store">
    @csrf
    <div>
      <label for="title">Title:</label>
      <input type="text" id="title" name="title" />
    </div>
    <div>
      <label for="year">Year:</label>
      <input type="text" id="year" name="year" />
    </div>
    <div>
      <label for="duration">Duration:</label>
      <input type="text" id="duration" name="duration" />
    </div>
    <div>
  <fieldset>
    <legend>Select a certificate for your film:</legend>
    @foreach ($certificates as $certificate)
    <label for="{{$certificate->name}}">
      <input
        type="radio"
        name="certificate"
        id="{{$certificate->name}}"
        value="{{$certificate->id}}"
      />
      {{$certificate->name}}
    </label>
    @endforeach
  </fieldset>
</div>
    <div>
      <button type="submit">Save the Film</button>
    </div>
    
  </form>
</x-layout>