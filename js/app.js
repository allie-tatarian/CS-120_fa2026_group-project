//interactive and transactional and it must perform a useful service for the user
function requireFilled(ids)
{
    for (var i = 0; i < ids.length; i++)
    {
        var elem = document.getElementById(ids[i]);
        if (elem.value.trim() == "")
        {
            alert("Please fill in all fields.");
            elem.focus();
            return false;
        }
    }
    return true;
}

function splitTotal(memberIds)
{
    var total = 0;
   
    for (var i = 0; i < memberIds.length; i++)
    {
        var val = parseFloat(document.getElementById("contrib_" + memberIds[i]).value);
       
        if (!isNaN(val))
            total += val;
    }
    return total;
}

function updateSplitTotal(memberIds)
{
    document.getElementById("split-total").innerHTML = splitTotal(memberIds).toFixed(2);

}

//if used, all contribution percentages for a group must total 100%.
function validateSplit(memberIds)
{
    var total = splitTotal(memberIds);
   
    if (Math.abs(total - 100) > 0.01)
    {
        alert("Contribution percentages must add up to 100% (currently " + total.toFixed(2) + "%).");
        return false;
    }
   
    return true;
}
