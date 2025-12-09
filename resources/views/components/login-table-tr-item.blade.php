<tr class="p-5 m-2">
    <td class="border border-gray-200 rounded-lg ">
        <table>
            <tbody>
                <tr>
                    <td>
                        <a href="{{ $link }}">
                            <div class="m-5">
                                
                                @isset($img)
                                    <img style="max-width: 30px; max-heigth: 30px;"src="{{$img}}" alt="{{$alt}}">    
                                @endisset

                                @isset($icon)
                                    <button class="material-icons mdc-top-app-bar__action-item mdc-icon-button">{{$icon}}</button>
                                @endisset
                                                                
                            </div>
                        </a>
                    </td>
                    <td>
                        <a href="{{ $link }}">
                            <div  class="m-5">
                                <span>{{$label}}</span>
                            </div>    
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </td>
</tr>