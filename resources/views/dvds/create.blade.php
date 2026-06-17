<form action="/dvds" method="POST">
    <label>
        Title
        <input name="title">
    </label>
    @error('title')
    <p style="background:pink">{{$message}}</p>
    @enderror
    <label>
        Release Year
        <input name="release_year" type="number">
    </label>
    @error('release_year')
        <p style="background:pink">{{$message}}</p>
    @enderror
    <h3>Languages</h3>
    <div id="languages">
        <input name="languages[]" placeholder="English">
    </div>
    @error('languages.*')
        <p style="background:pink">{{$message}}</p>
    @enderror
    <button type="button" onclick="addLanguage()">
        Add language
    </button>
    <button>
        Save DVD
    </button>
</form>

<script>
function addLanguage() {
    document
        .getElementById('languages')
        .insertAdjacentHTML(
            'beforeend',
            `
            <div>
                <input name="languages[]" placeholder="Language">
                <button type="button" onclick="this.parentElement.remove()">
                    Remove
                </button>
            </div>
            `
        );
}
</script>